<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>LEADERSHIP EVENT</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Jost:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="{{ template_asset('css/events.css') }}?v=cyan1">
    <link rel="stylesheet" href="/vendor/microweber-packages/frontend-assets-libs/mw-icons-mind/line/style.css">
    <link rel="stylesheet" href="/vendor/microweber-packages/frontend-assets-libs/mdi/css/materialdesignicons.min.css">
</head>
<body class="Events">
    <header class="site-header">
        <div class="wrap">
            <a class="brand" href="#top"><b>LEADERSHIP<br>EVENT</b></a>
            <button class="nav-toggle" type="button" aria-label="Menu" aria-expanded="false" aria-controls="site-nav"><span></span><span></span><span></span></button>
            <nav class="nav" id="site-nav" aria-label="Primary">
                <a class="is-home" href="#top">Home</a>
                <a href="#about">About</a>
                <a href="#speakers">Speakers</a>
                <a href="#schedules">Schedules</a>
                <a href="#pricing">Pricing</a>
                <a href="#venue">Venue</a>
                <a href="#contact">Contact</a>
            </nav>
            <a class="buy" href="#pricing">Buy Tickets</a>
        </div>
    </header>

    <main id="top">
        <section class="hero" style="background-image:url('{{ template_asset('img/leadership/hero.jpg') }}')">
            <div class="hero-overlay"></div>
            <div class="wrap hero-copy">
                <h1><u>LEADERSHIP</u> CONFERENCE 2024</h1>
                <div class="when">
                    <span>July 12 to 18, 2022</span>
                    <span>Times Square, NY</span>
                </div>
                <a class="down" href="#about" aria-label="Down">↓</a>
            </div>
            <div class="wrap highlights">
                <article class="highlight">
                    <img src="{{ template_asset('img/leadership/highlight-2021.jpg') }}" alt="Audience in a darkened auditorium">
                    <div class="highlight-info">
                        <h2>2021 Highlights</h2>
                    </div>
                </article>
                <article class="highlight">
                    <img src="{{ template_asset('img/leadership/highlight-2022.jpg') }}" alt="Conference audience in a hall">
                    <div class="highlight-info">
                        <h2>2022 Highlights</h2>
                    </div>
                </article>
                <article class="highlight">
                    <img src="{{ template_asset('img/leadership/highlight-2023.jpg') }}" alt="Audience seated in a lecture hall">
                    <div class="highlight-info">
                        <h2>2023 Highlights</h2>
                    </div>
                </article>
            </div>
        </section>

        <section class="story" id="about">
            <div class="wrap story-grid">
                <div>
                    <h2 class="kicker">Our <span>Story</span></h2>
                    <p class="lede">The importance of Leadership Conference in 2022</p>
                    <p>The Leadership Conference brings together founders, executives and rising talent for a week of talks, workshops and connection. Join us to learn from the people shaping tomorrow's organisations.</p>
                    <div class="actions">
                        <a class="btn" href="#speakers">Learn more</a>
                        <a class="btn ghost" href="#schedules">Learn more</a>
                    </div>
                </div>
                <div>
                    <p>Three days of keynotes and hands-on sessions, built for leaders who want to grow their teams and themselves.</p>
                    <div class="attend">
                        <div class="faces">
                            <img src="{{ template_asset('img/leadership/face-1.jpg') }}" alt="Attendee">
                            <img src="{{ template_asset('img/leadership/face-2.jpg') }}" alt="Attendee">
                            <img src="{{ template_asset('img/leadership/face-3.jpg') }}" alt="Attendee">
                            <img src="{{ template_asset('img/leadership/face-4.jpg') }}" alt="Attendee">
                        </div>
                        <strong>120+ People are attending with us</strong>
                    </div>
                </div>
            </div>
        </section>

        <section class="speakers" id="speakers">
            <div class="wrap">
                <h2 class="kicker">Our <u>Speakers</u></h2>
                <p class="intro">Meet the founders, coaches and industry leaders taking the stage this year.</p>
                <div class="speaker-grid">
                    <figure class="speaker featured">
                        <img src="{{ template_asset('img/leadership/logan.jpg') }}" alt="Logan Wilson">
                        <figcaption>
                            <span class="tag">Featured</span>
                            <strong>Logan Wilson</strong>
                            <em>CEO / Founder</em>
                        </figcaption>
                    </figure>
                    <figure class="speaker">
                        <img src="{{ template_asset('img/leadership/natalie.jpg') }}" alt="Natalie">
                        <figcaption>
                            <strong>Natalie</strong>
                            <em>Event Planner</em>
                        </figcaption>
                    </figure>
                    <figure class="speaker">
                        <img src="{{ template_asset('img/leadership/thomas.jpg') }}" alt="Thomas">
                        <figcaption>
                            <strong>Thomas</strong>
                            <em>Startup Coach</em>
                        </figcaption>
                    </figure>
                    <figure class="speaker">
                        <img src="{{ template_asset('img/leadership/isabella.jpg') }}" alt="Isabella">
                        <figcaption>
                            <strong>Isabella</strong>
                            <em>Event Manager</em>
                        </figcaption>
                    </figure>
                    <figure class="speaker">
                        <img src="{{ template_asset('img/leadership/samantha.jpg') }}" alt="Samantha">
                        <figcaption>
                            <strong>Samantha</strong>
                            <em>Top Level Speaker</em>
                        </figcaption>
                    </figure>
                </div>
            </div>
        </section>

        <section class="schedules" id="schedules">
            <div class="wrap">
                <h2 class="kicker">Next <u>Schedules</u></h2>
                <div class="days" role="tablist">
                    <button type="button" role="tab" aria-selected="true" data-day="one">Day One</button>
                    <button type="button" role="tab" aria-selected="false" data-day="two">Day Two</button>
                    <button type="button" role="tab" aria-selected="false" data-day="three">Day Three</button>
                    <button type="button" role="tab" aria-selected="false" data-day="four">Day Four</button>
                </div>

                <div class="day active" id="day-one" data-day="one">
                    <article class="session">
                        <img class="shot" src="{{ template_asset('img/leadership/sched-crowd.jpg') }}" alt="">
                        <div>
                            <h3>Startup Development Ideas</h3>
                            <p>A practical session on turning an early idea into a product customers actually want, with real examples from the field.</p>
                            <div class="meta">
                                <div class="who">
                                    <img src="{{ template_asset('img/leadership/logan.jpg') }}" alt="">
                                    <div><strong>Logan Wilson</strong><p>CEO / Founder</p></div>
                                </div>
                                <span><i class="mw-micon-Clock-Forward"></i>9:00 - 9:45 AM</span>
                                <span><i class="mw-micon-Calendar-4"></i>Conference Hall 3</span>
                            </div>
                        </div>
                    </article>
                    <article class="session">
                        <img class="shot" src="{{ template_asset('img/leadership/sched-clayton.jpg') }}" alt="">
                        <div>
                            <h3>Introduction to Online Businesses</h3>
                            <p>The essentials of launching and running a business online, from first sale to a repeatable growth plan.</p>
                            <div class="meta">
                                <div class="who">
                                    <img src="{{ template_asset('img/leadership/natalie.jpg') }}" alt="">
                                    <div><strong>Natalie</strong><p>EVENT PLANNER</p></div>
                                </div>
                                <span><i class="mw-micon-Clock-Forward"></i>10:00 - 10:45 AM</span>
                                <span><i class="mw-micon-Calendar-4"></i>100-D Room</span>
                            </div>
                        </div>
                    </article>
                    <article class="session">
                        <img class="shot" src="{{ template_asset('img/leadership/sched-presenter.jpg') }}" alt="">
                        <div>
                            <h3>Bootstrapping Startup</h3>
                            <p>How to grow a company on your own terms without outside funding, and the trade-offs that come with it.</p>
                            <div class="meta">
                                <div class="who">
                                    <img src="{{ template_asset('img/leadership/thomas.jpg') }}" alt="">
                                    <div><strong>Logan Wilson</strong><p>CEO / Founder</p></div>
                                </div>
                                <span><i class="mw-micon-Clock-Forward"></i>11:00 - 11:45 AM</span>
                                <span><i class="mw-micon-Calendar-4"></i>100-B Room</span>
                            </div>
                        </div>
                    </article>
                </div>

                <div class="day" id="day-two" data-day="two">
                    <article class="session">
                        <img class="shot" src="{{ template_asset('img/leadership/sched-crowd.jpg') }}" alt="">
                        <div>
                            <h3>Building a famous company</h3>
                            <p>What it really takes to build a brand people recognise and trust, from culture to consistent execution.</p>
                            <div class="meta">
                                <div class="who">
                                    <img src="{{ template_asset('img/leadership/isabella.jpg') }}" alt="">
                                    <div><strong>Isabella</strong><p>EVENT MANAGER</p></div>
                                </div>
                                <span><i class="mw-micon-Clock-Forward"></i>9:00 - 9:45 AM</span>
                                <span><i class="mw-micon-Calendar-4"></i>Conference Hall 2</span>
                            </div>
                        </div>
                    </article>
                    <article class="session">
                        <img class="shot" src="{{ template_asset('img/leadership/sched-jason.jpg') }}" alt="">
                        <div>
                            <h3>Dev Ops life in corporate</h3>
                            <p>A look at how modern engineering teams ship faster and more reliably inside large organisations.</p>
                            <div class="meta">
                                <div class="who">
                                    <img src="{{ template_asset('img/leadership/samantha.jpg') }}" alt="">
                                    <div><strong>Samantha</strong><p>TOP LEVEL SPEAKER</p></div>
                                </div>
                                <span><i class="mw-micon-Clock-Forward"></i>9:00 - 9:45 AM</span>
                                <span><i class="mw-micon-Calendar-4"></i>Conference Hall 3</span>
                            </div>
                        </div>
                    </article>
                </div>

                <div class="day" id="day-three" data-day="three">
                    <article class="session">
                        <img class="shot" src="{{ template_asset('img/leadership/sched-crowd.jpg') }}" alt="">
                        <div>
                            <h3>Maintaining a successful business</h3>
                            <p>Keeping momentum after the launch: retaining customers, leading a team and staying resilient through change.</p>
                            <div class="meta">
                                <div class="who">
                                    <img src="{{ template_asset('img/leadership/isabella.jpg') }}" alt="">
                                    <div><strong>Isabella</strong><p>EVENT MANAGER</p></div>
                                </div>
                                <span><i class="mw-micon-Clock-Forward"></i>9:00 - 9:45 AM</span>
                                <span><i class="mw-micon-Calendar-4"></i>Conference Hall 1</span>
                            </div>
                        </div>
                    </article>
                    <article class="session">
                        <img class="shot" src="{{ template_asset('img/leadership/sched-jason.jpg') }}" alt="">
                        <div>
                            <h3>Working Life in Corporate Environment</h3>
                            <p>Navigating careers, communication and well-being in the day-to-day of a busy corporate workplace.</p>
                            <div class="meta">
                                <div class="who">
                                    <img src="{{ template_asset('img/leadership/samantha.jpg') }}" alt="">
                                    <div><strong>Logan Wilson</strong><p>CEO / Founder</p></div>
                                </div>
                                <span><i class="mw-micon-Clock-Forward"></i>9:00 - 9:45 AM</span>
                                <span><i class="mw-micon-Calendar-4"></i>Conference Hall 3</span>
                            </div>
                        </div>
                    </article>
                </div>

                <div class="day" id="day-four" data-day="four">
                    <article class="session">
                        <img class="shot" src="{{ template_asset('img/leadership/sched-party.jpg') }}" alt="">
                        <div>
                            <h3>After Party at the fullest</h3>
                            <p>Wind down with food, music and good company as we celebrate the end of the conference together.</p>
                            <div class="meta">
                                <span><i class="mw-micon-Clock-Forward"></i>8:00 - 9:00 AM</span>
                                <span><i class="mw-micon-Calendar-4"></i>Conference Hall 2</span>
                            </div>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <section class="cta" style="background-image:url('{{ template_asset('img/leadership/hero.jpg') }}')">
            <div class="overlay"></div>
            <div class="wrap">
                <div>
                    <h2>Become an event speaker?</h2>
                    <p>Have a story worth sharing? Apply to speak and inspire a room full of ambitious leaders.</p>
                </div>
                <a class="btn" href="#contact">Register Today</a>
            </div>
        </section>

        <section class="pricing" id="pricing">
            <div class="wrap">
                <h2 class="kicker">Get Your <u>Tickets</u></h2>
                <div class="tiers">
                    <article class="tier">
                        <div class="cap">
                            <h3>Early Bird</h3>
                            <p class="price">$640</p>
                        </div>
                        <div class="tier-body">
                            <p><i class="mw-micon-Coffee-toGo"></i> All-Day Coffee + Snacks</p>
                            <p><i class="mw-micon-Video-GameController"></i> After Party</p>
                            <p><i class="mw-micon-Support"></i> 24/7 Support</p>
                            <p class="plain">Quick group meetings for multiple teams</p>
                            <a class="btn" href="#contact">Buy Tickets</a>
                        </div>
                    </article>
                    <article class="tier">
                        <div class="cap">
                            <h3>Gold</h3>
                            <p class="price">$840</p>
                        </div>
                        <div class="tier-body">
                            <p><i class="mw-micon-Coffee-toGo"></i> All-Day Coffee + Snacks</p>
                            <p><i class="mw-micon-People-onCloud"></i> Group Meetings + After Party</p>
                            <p><i class="mw-micon-Support"></i> 24/7 Support + Instant Chats</p>
                            <p class="plain">Quick group meetings for multiple teams</p>
                            <a class="btn" href="#contact">Buy Tickets</a>
                        </div>
                    </article>
                    <article class="tier">
                        <div class="cap">
                            <h3>Platinum</h3>
                            <p class="price">$1,240</p>
                        </div>
                        <div class="tier-body">
                            <p><i class="mw-micon-Money"></i> Cashback $200</p>
                            <p><i class="mw-micon-People-onCloud"></i> Private Meetings + After Party</p>
                            <p><i class="mw-micon-Support"></i> 24/7 Support + Instant Chats</p>
                            <p class="plain">group talks and private chats for multiple teams</p>
                            <a class="btn" href="#contact">Buy Tickets</a>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <section class="venue" id="venue" style="background-image:url('{{ template_asset('img/leadership/trees.jpg') }}')">
            <div class="wrap">
                <h2 class="kicker">Here you go <u>Venue</u></h2>
                <div class="venue-grid">
                    <img class="map" alt="Map of Times Square, New York" src="{{ template_asset('img/map-times-square.jpg') }}">
                    <aside class="venue-card">
                        <h3>Times Square</h3>
                        <div>
                            <p><strong>102 South. 7th Street, New York, NY 10036, USA</strong></p>
                            <p>{{ 'hi@company.com' }}</p>
                            <p>010-020-0340</p>
                        </div>
                    </aside>
                </div>
            </div>
        </section>

        <section class="contact" id="contact" style="background-image:url('{{ template_asset('img/leadership/contact-bg.jpg') }}')">
            <div class="overlay"></div>
            <div class="wrap">
                <form class="card" action="#" method="post" onsubmit="return false">
                    <h2>Please Say Hi</h2>
                    <div class="fields">
                        <input type="text" name="name" placeholder="Name">
                        <input type="email" name="email" placeholder="Email">
                        <input type="text" name="subject" placeholder="Subject">
                        <textarea name="message" rows="4" placeholder="Message"></textarea>
                        <button class="btn" type="submit">Send</button>
                    </div>
                </form>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="wrap">
            <div class="foot-top">
                <a class="brand" href="#top"><b>LEADERSHIP<br>EVENT</b></a>
                <div class="socials">
                    <a href="https://facebook.com/" aria-label="Facebook"><i class="mdi mdi-facebook mdi-36px"></i></a>
                    <a href="https://twitter.com/" aria-label="Twitter"><i class="mdi mdi-twitter mdi-36px"></i></a>
                    <a href="https://youtube.com/user/" aria-label="YouTube"><i class="mdi mdi-youtube mdi-36px"></i></a>
                    <a href="https://linkedin.com/in/" aria-label="LinkedIn"><i class="mdi mdi-linkedin mdi-36px"></i></a>
                </div>
            </div>
            <nav aria-label="Footer">
                <a href="#top">Home</a>
                <a href="#about">Blog</a>
                <a href="#pricing">Shop</a>
                <a href="#contact">Contact us</a>
            </nav>
            <p class="copy">© All Rights Reserved.</p>
        </div>
    </footer>
    <script>
        document.querySelectorAll('.days button').forEach(function (button) {
            button.addEventListener('click', function () {
                var day = button.getAttribute('data-day');
                document.querySelectorAll('.days button').forEach(function (item) {
                    item.setAttribute('aria-selected', item === button ? 'true' : 'false');
                });
                document.querySelectorAll('.day').forEach(function (panel) {
                    panel.classList.toggle('active', panel.getAttribute('data-day') === day);
                });
            });
        });
        var toggle = document.querySelector('.nav-toggle');
        var nav = document.getElementById('site-nav');
        if (toggle && nav) {
            toggle.addEventListener('click', function () {
                var open = nav.classList.toggle('open');
                toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            });
        }
    </script>
<script>
/* mw-menu-close */
(function () {
    var root = document.querySelector('.site-header');
    var btn = document.querySelector('.nav-toggle');
    var nav = document.querySelector('#site-nav');
    if (!root || !nav) return;
    function isOpen() { return nav.classList.contains('open'); }
    function closeMenu() {
        nav.classList.remove('open');
        if (btn) {
            btn.setAttribute('aria-expanded', 'false');
            btn.setAttribute('aria-label', 'Menu');
        }
    }
    root.addEventListener('click', function (event) {
        if (event.target.closest('a')) closeMenu();
    });
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') closeMenu();
    });
    document.addEventListener('click', function (event) {
        if (!isOpen()) return;
        if (root.contains(event.target)) return;
        closeMenu();
    });
    if (btn) {
        btn.addEventListener('click', function () {
            var open = isOpen();
            btn.setAttribute('aria-expanded', open ? 'true' : 'false');
            btn.setAttribute('aria-label', open ? 'Close menu' : 'Menu');
        });
    }
})();
</script>

</body>
</html>
