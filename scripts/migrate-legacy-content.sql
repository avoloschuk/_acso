-- Content-only migration: legacy DB `acso` (old prod copy) -> dev DB `acso_dev`.
-- Copies: published posts + published pages + all attachments + categories/tags.
-- Drops: plugins data, shortcodes (stripped, inner text kept), revisions, drafts, pending,
--        comments, menus, users (all posts reassigned to dev admin, ID 1).
-- Run only against the local Docker db container. Touches acso_dev only (writes); reads acso.
-- Re-runnable: wipes acso_dev content tables first.

SET FOREIGN_KEY_CHECKS = 0;

-- 1. Wipe default dev content (fresh install: "Hello world", sample page, default category)
TRUNCATE acso_dev.wp_term_relationships;
TRUNCATE acso_dev.wp_term_taxonomy;
TRUNCATE acso_dev.wp_terms;
TRUNCATE acso_dev.wp_termmeta;
TRUNCATE acso_dev.wp_postmeta;
TRUNCATE acso_dev.wp_posts;
TRUNCATE acso_dev.wp_comments;
TRUNCATE acso_dev.wp_commentmeta;

-- 2. Taxonomies: categories and tags only (same term IDs as legacy)
INSERT INTO acso_dev.wp_terms (term_id, name, slug, term_group)
  SELECT DISTINCT t.term_id, t.name, t.slug, t.term_group
  FROM acso.wp_terms t
  JOIN acso.wp_term_taxonomy tt USING (term_id)
  WHERE tt.taxonomy IN ('category', 'post_tag');

INSERT INTO acso_dev.wp_term_taxonomy (term_taxonomy_id, term_id, taxonomy, description, parent, count)
  SELECT term_taxonomy_id, term_id, taxonomy, description, parent, 0
  FROM acso.wp_term_taxonomy
  WHERE taxonomy IN ('category', 'post_tag');

-- 3. Posts: published posts + published pages + all attachments.
--    post_author -> 1 (dev admin); comments closed; shortcodes stripped (inner text kept).
INSERT INTO acso_dev.wp_posts (
  ID, post_author, post_date, post_date_gmt, post_content, post_title, post_excerpt,
  post_status, comment_status, ping_status, post_password, post_name, to_ping, pinged,
  post_modified, post_modified_gmt, post_content_filtered, post_parent, guid,
  menu_order, post_type, post_mime_type, comment_count
)
SELECT
  ID, 1, post_date, post_date_gmt,
  REGEXP_REPLACE(post_content, '\\[/?[A-Za-z_][A-Za-z0-9_-]*[^\\]]*\\]', ''),
  post_title, post_excerpt,
  post_status, 'closed', 'closed', post_password, post_name, to_ping, pinged,
  post_modified, post_modified_gmt, post_content_filtered, post_parent, guid,
  menu_order, post_type, post_mime_type, 0
FROM acso.wp_posts
WHERE (post_type IN ('post', 'page') AND post_status = 'publish')
   OR post_type = 'attachment';

-- 4. Parent links: attachments whose parent was not migrated become unattached
UPDATE acso_dev.wp_posts
SET post_parent = 0
WHERE post_type = 'attachment'
  AND post_parent NOT IN (SELECT ID FROM (SELECT ID FROM acso_dev.wp_posts) AS p);

-- 5. Post meta needed for images and page templates only
INSERT INTO acso_dev.wp_postmeta (post_id, meta_key, meta_value)
  SELECT pm.post_id, pm.meta_key, pm.meta_value
  FROM acso.wp_postmeta pm
  WHERE pm.meta_key IN ('_thumbnail_id', '_wp_attached_file', '_wp_attachment_metadata', '_wp_page_template')
    AND pm.post_id IN (SELECT ID FROM acso_dev.wp_posts);

-- 6. Relationships: only migrated posts and only categories/tags
INSERT INTO acso_dev.wp_term_relationships (object_id, term_taxonomy_id, term_order)
  SELECT tr.object_id, tr.term_taxonomy_id, tr.term_order
  FROM acso.wp_term_relationships tr
  WHERE tr.object_id IN (SELECT ID FROM acso_dev.wp_posts WHERE post_type IN ('post', 'page'))
    AND tr.term_taxonomy_id IN (SELECT term_taxonomy_id FROM acso_dev.wp_term_taxonomy);

-- 7. Term counts recalculated for published posts
UPDATE acso_dev.wp_term_taxonomy tt
SET tt.count = (
  SELECT COUNT(*)
  FROM acso_dev.wp_term_relationships tr
  JOIN acso_dev.wp_posts p ON p.ID = tr.object_id AND p.post_status = 'publish' AND p.post_type = 'post'
  WHERE tr.term_taxonomy_id = tt.term_taxonomy_id
)
WHERE tt.taxonomy IN ('category', 'post_tag');

-- 8. Default category must exist in dev (fresh install pointed at its own default)
UPDATE acso_dev.wp_options
SET option_value = (
  SELECT t.term_id FROM acso_dev.wp_terms t
  JOIN acso_dev.wp_term_taxonomy tt USING (term_id)
  WHERE tt.taxonomy = 'category' ORDER BY tt.count DESC LIMIT 1
)
WHERE option_name = 'default_category';

SET FOREIGN_KEY_CHECKS = 1;

-- Report
SELECT 'posts'       AS what, COUNT(*) AS n FROM acso_dev.wp_posts WHERE post_type = 'post'
UNION ALL SELECT 'pages',       COUNT(*) FROM acso_dev.wp_posts WHERE post_type = 'page'
UNION ALL SELECT 'attachments', COUNT(*) FROM acso_dev.wp_posts WHERE post_type = 'attachment'
UNION ALL SELECT 'categories',  COUNT(*) FROM acso_dev.wp_term_taxonomy WHERE taxonomy = 'category'
UNION ALL SELECT 'tags',        COUNT(*) FROM acso_dev.wp_term_taxonomy WHERE taxonomy = 'post_tag'
UNION ALL SELECT 'shortcodes_left', COUNT(*) FROM acso_dev.wp_posts
  WHERE post_type IN ('post','page') AND post_content REGEXP '\\[/?[A-Za-z_][A-Za-z0-9_-]*[^\\]]*\\]';
