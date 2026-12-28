<?php
/**
 * Page "Про нас" (slug acsa): markup of prototype/about.html.
 *
 * Mission, history, team, board, partners and reports are prototype placeholders
 * until the client answers (_docs/client-questions.md). Contact form is not included yet.
 *
 * @package acso
 */

get_header();
$acso_img = get_template_directory_uri() . '/assets/img';
?>
        <section class="page-head page-head--image" style="--head-image: url('<?php echo esc_url( $acso_img ); ?>/head-about.jpg')">
            <div class="container">
                <h1>Про нас</h1>
                <p class="page-head__lead">Аналітичний центр місцевої демократії, громадської участі та розвитку громад.</p>
                
            </div>
        </section>
        <nav class="subnav" aria-label="Розділи сторінки"><div class="container"><ul><li><a href="#mission" data-subnav-link>Місія</a></li><li><a href="#history" data-subnav-link>Історія</a></li><li><a href="#team" data-subnav-link>Команда</a></li><li><a href="#partners" data-subnav-link>Партнери</a></li><li><a href="#structure" data-subnav-link>Структура</a></li><li><a href="#board" data-subnav-link>Правління і ревізори</a></li><li><a href="#documents" data-subnav-link>Документи</a></li><li><a href="#reports" data-subnav-link>Звіти</a></li><li><a href="#contacts" data-subnav-link>Контакти</a></li></ul></div></nav>
        <section class="section" id="mission">
            <div class="container mission">
                <h2>Місія</h2>
                <p class="page-head__lead page-head__lead--surface">Сприяємо розбудові демократії та спроможних громад через самоорганізацію населення й дієву громадську участь у справах місцевого значення.</p>
            </div>
        </section>
        <section class="section bg-light" id="history">
            <div class="container history">
                <div>
                    <h2>Історія</h2>
                    <p class="form-hint">Приклад наповнення — редагується в адмінці.</p>
                </div>
                <ol class="timeline">
                    <li><span class="timeline__year">2006</span><h3>Заснування Асоціації</h3><p>Об'єднання експертів і практиків місцевого самоврядування навколо ідеї самоорганізації населення.</p></li>
                    <li><span class="timeline__year">2012</span><h3>Перші ресурсні центри</h3><p>Відкриття регіональних центрів підтримки громадської участі.</p></li>
                    <li><span class="timeline__year">2017</span><h3>Модельний статут громади</h3><p>Розробка та поширення модельного статуту територіальної громади.</p></li>
                    <li><span class="timeline__year">2022</span><h3>Підтримка громад під час війни</h3><p>Програми стійкості, безпеки та відновлення громад.</p></li>
                </ol>
            </div>
        </section>
        <section class="section" id="team">
            <div class="container">
                <div class="section-header"><h2>Команда</h2></div>
                <div class="team-grid">
                    <article class="team-card">
                        <div class="team-card__photo">
                            <img src="<?php echo esc_url( $acso_img ); ?>/team/team-01.jpg" alt="" width="400" height="400" loading="lazy" decoding="async">
                        </div>
                        <div class="team-card__body">
                            <h3 class="team-card__name">Олена Ковальчук</h3>
                            <p class="team-card__role">Проєктна менеджерка</p>
                        </div>
                    </article>
                    <article class="team-card">
                        <div class="team-card__photo">
                            <img src="<?php echo esc_url( $acso_img ); ?>/team/team-02.jpg" alt="" width="400" height="400" loading="lazy" decoding="async">
                        </div>
                        <div class="team-card__body">
                            <h3 class="team-card__name">Андрій Крупник</h3>
                            <p class="team-card__role">Виконавчий директор</p>
                        </div>
                    </article>
                    <article class="team-card">
                        <div class="team-card__photo">
                            <img src="<?php echo esc_url( $acso_img ); ?>/team/team-03.jpg" alt="" width="400" height="400" loading="lazy" decoding="async">
                        </div>
                        <div class="team-card__body">
                            <h3 class="team-card__name">Галина Семенець</h3>
                            <p class="team-card__role">Аналітикиня</p>
                        </div>
                    </article>
                    <article class="team-card">
                        <div class="team-card__photo">
                            <img src="<?php echo esc_url( $acso_img ); ?>/team/team-04.jpg" alt="" width="400" height="400" loading="lazy" decoding="async">
                        </div>
                        <div class="team-card__body">
                            <h3 class="team-card__name">Ірина Іванова</h3>
                            <p class="team-card__role">Координаторка мережі РЦ</p>
                        </div>
                    </article>
                    <article class="team-card">
                        <div class="team-card__photo">
                            <img src="<?php echo esc_url( $acso_img ); ?>/team/team-05.jpg" alt="" width="400" height="400" loading="lazy" decoding="async">
                        </div>
                        <div class="team-card__body">
                            <h3 class="team-card__name">Микола Петренко</h3>
                            <p class="team-card__role">Юрист</p>
                        </div>
                    </article>
                    <article class="team-card">
                        <div class="team-card__photo">
                            <img src="<?php echo esc_url( $acso_img ); ?>/team/team-06.jpg" alt="" width="400" height="400" loading="lazy" decoding="async">
                        </div>
                        <div class="team-card__body">
                            <h3 class="team-card__name">Світлана Мельник</h3>
                            <p class="team-card__role">Комунікаційна менеджерка</p>
                        </div>
                    </article>
                </div>
            </div>
        </section>
        <section class="section bg-light" id="partners">
            <div class="container">
                <div class="section-header"><h2>Партнери</h2></div>
                <div class="partners-grid"><a class="partner-tile" href="#" target="_blank" rel="noopener"><span class="partner-tile__logo">Міжнародний фонд «Відродження»</span><span class="partner-tile__url">irf.ua</span></a><a class="partner-tile" href="#" target="_blank" rel="noopener"><span class="partner-tile__logo">Фонд Східна Європа</span><span class="partner-tile__url">eef.org.ua</span></a><a class="partner-tile" href="#" target="_blank" rel="noopener"><span class="partner-tile__logo">Партнерська організація</span><span class="partner-tile__url">partner.org</span></a><a class="partner-tile" href="#" target="_blank" rel="noopener"><span class="partner-tile__logo">Партнерська організація</span><span class="partner-tile__url">partner.org</span></a><a class="partner-tile" href="#" target="_blank" rel="noopener"><span class="partner-tile__logo">Асоціація міст (приклад)</span><span class="partner-tile__url">example.org</span></a><a class="partner-tile" href="#" target="_blank" rel="noopener"><span class="partner-tile__logo">Мережа громад (приклад)</span><span class="partner-tile__url">example.org</span></a><a class="partner-tile" href="#" target="_blank" rel="noopener"><span class="partner-tile__logo">Донор (приклад)</span><span class="partner-tile__url">example.org</span></a><a class="partner-tile" href="#" target="_blank" rel="noopener"><span class="partner-tile__logo">Університет (приклад)</span><span class="partner-tile__url">example.edu</span></a></div>
            </div>
        </section>
        <section class="section" id="structure">
            <div class="container">
                <div class="section-header"><h2>Організаційна структура</h2></div>
                <ol class="org-chart">
                    <li><strong>Загальні збори</strong><span>Вищий орган Асоціації</span></li>
                    <li class="org-chart__split">
                        <div><strong>Правління</strong><span>Керівний орган між зборами</span></div>
                        <div><strong>Ревізійна комісія</strong><span>Контроль діяльності Асоціації</span></div>
                    </li>
                    <li><strong>Виконавча дирекція</strong><span>Поточна робота, аналітика та мережа ресурсних центрів</span></li>
                </ol>
            </div>
        </section>
        <section class="section bg-light" id="board">
            <div class="container">
                <div class="section-header"><h2>Правління і ревізори</h2></div>
                <div class="team-grid">
                    <article class="team-card">
                        <div class="team-card__photo">
                            <img src="<?php echo esc_url( $acso_img ); ?>/board/board-01.jpg" alt="" width="400" height="400" loading="lazy" decoding="async">
                        </div>
                        <div class="team-card__body">
                            <h3 class="team-card__name">Олена Ковальчук</h3>
                            <p class="team-card__role">Голова правління</p>
                        </div>
                    </article>
                    <article class="team-card">
                        <div class="team-card__photo">
                            <img src="<?php echo esc_url( $acso_img ); ?>/board/board-02.jpg" alt="" width="400" height="400" loading="lazy" decoding="async">
                        </div>
                        <div class="team-card__body">
                            <h3 class="team-card__name">Тарас Бондар</h3>
                            <p class="team-card__role">Член правління</p>
                        </div>
                    </article>
                    <article class="team-card">
                        <div class="team-card__photo">
                            <img src="<?php echo esc_url( $acso_img ); ?>/board/board-03.jpg" alt="" width="400" height="400" loading="lazy" decoding="async">
                        </div>
                        <div class="team-card__body">
                            <h3 class="team-card__name">Марія Лисенко</h3>
                            <p class="team-card__role">Членкиня правління</p>
                        </div>
                    </article>
                    <article class="team-card">
                        <div class="team-card__photo">
                            <img src="<?php echo esc_url( $acso_img ); ?>/board/board-04.jpg" alt="" width="400" height="400" loading="lazy" decoding="async">
                        </div>
                        <div class="team-card__body">
                            <h3 class="team-card__name">Віктор Савченко</h3>
                            <p class="team-card__role">Голова ревізійної комісії</p>
                        </div>
                    </article>
                    <article class="team-card">
                        <div class="team-card__photo">
                            <img src="<?php echo esc_url( $acso_img ); ?>/board/board-05.jpg" alt="" width="400" height="400" loading="lazy" decoding="async">
                        </div>
                        <div class="team-card__body">
                            <h3 class="team-card__name">Наталія Гончар</h3>
                            <p class="team-card__role">Членкиня ревізійної комісії</p>
                        </div>
                    </article>
                    <article class="team-card">
                        <div class="team-card__photo">
                            <img src="<?php echo esc_url( $acso_img ); ?>/board/board-06.jpg" alt="" width="400" height="400" loading="lazy" decoding="async">
                        </div>
                        <div class="team-card__body">
                            <h3 class="team-card__name">Юрій Шевченко</h3>
                            <p class="team-card__role">Член ревізійної комісії</p>
                        </div>
                    </article>
                </div>
            </div>
        </section>
        <section class="section" id="documents">
            <div class="container">
                <div class="section-header"><h2>Документи</h2></div>
                <div class="doc-buttons">
                    <a class="btn btn-outline" href="#">Статут Асоціації</a>
                    <a class="btn btn-outline" href="#">Стратегія Асоціації</a>
                </div>
            </div>
        </section>
        <section class="section bg-light" id="reports">
            <div class="container">
                <div class="section-header"><h2>Річні звіти</h2></div>
                <div class="cards-grid">
                    <a class="file-card" href="#" download><span class="file-card__icon">PDF</span><span><span class="file-card__name">Річний звіт 2026</span><span class="file-card__size">PDF</span></span><span class="file-card__action"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 4v11"/><path d="m7 10 5 5 5-5"/><path d="M5 20h14"/></svg></span></a>
                    <a class="file-card" href="#" download><span class="file-card__icon">PDF</span><span><span class="file-card__name">Річний звіт 2025</span><span class="file-card__size">PDF</span></span><span class="file-card__action"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 4v11"/><path d="m7 10 5 5 5-5"/><path d="M5 20h14"/></svg></span></a>
                    <a class="file-card" href="#" download><span class="file-card__icon">PDF</span><span><span class="file-card__name">Річний звіт 2024</span><span class="file-card__size">PDF</span></span><span class="file-card__action"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 4v11"/><path d="m7 10 5 5 5-5"/><path d="M5 20h14"/></svg></span></a>
                    <a class="file-card" href="#" download><span class="file-card__icon">PDF</span><span><span class="file-card__name">Річний звіт 2023</span><span class="file-card__size">PDF</span></span><span class="file-card__action"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 4v11"/><path d="m7 10 5 5 5-5"/><path d="M5 20h14"/></svg></span></a>
                    <a class="file-card" href="#" download><span class="file-card__icon">PDF</span><span><span class="file-card__name">Річний звіт 2022</span><span class="file-card__size">PDF</span></span><span class="file-card__action"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 4v11"/><path d="m7 10 5 5 5-5"/><path d="M5 20h14"/></svg></span></a>
                    <a class="file-card" href="#" download><span class="file-card__icon">PDF</span><span><span class="file-card__name">Річний звіт 2021</span><span class="file-card__size">PDF</span></span><span class="file-card__action"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 4v11"/><path d="m7 10 5 5 5-5"/><path d="M5 20h14"/></svg></span></a>
                    <a class="file-card" href="#" download><span class="file-card__icon">PDF</span><span><span class="file-card__name">Річний звіт 2020</span><span class="file-card__size">PDF</span></span><span class="file-card__action"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 4v11"/><path d="m7 10 5 5 5-5"/><path d="M5 20h14"/></svg></span></a>
                    <a class="file-card" href="#" download><span class="file-card__icon">PDF</span><span><span class="file-card__name">Річний звіт 2019</span><span class="file-card__size">PDF</span></span><span class="file-card__action"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 4v11"/><path d="m7 10 5 5 5-5"/><path d="M5 20h14"/></svg></span></a>
                    <a class="file-card" href="#" download><span class="file-card__icon">PDF</span><span><span class="file-card__name">Річний звіт 2018</span><span class="file-card__size">PDF</span></span><span class="file-card__action"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 4v11"/><path d="m7 10 5 5 5-5"/><path d="M5 20h14"/></svg></span></a>
                </div>
            </div>
        </section>
        <section class="section" id="contacts">
            <div class="container contact-layout">
                <div>
                    <h2>Контакти</h2>
                    <ul class="contact-list contact-list--spaced">
                        <li><span>Адреса</span>м. Київ, вул. Прикладна, 10</li>
                        <li><span>Email</span><a href="mailto:info@samoorg.com.ua">info@samoorg.com.ua</a></li>
                        <li><span>Телефон</span><a href="tel:+380440000000">+38 (044) 000-00-00</a></li>
                        <li><span>Facebook</span><a href="https://www.facebook.com/samoorg" target="_blank" rel="noopener noreferrer">facebook.com/samoorg</a></li>
                    </ul>
                </div>
                
            </div>
        </section>
<?php
get_footer();
