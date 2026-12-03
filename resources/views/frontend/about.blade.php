<x-frontend-layout>

    <!-- 1. CLUB INFO -->
    <section class="club-info">

        <div class="club-hero">
            <span class="club-badge">Founded in 2022</span>
            <h1>About Our Club</h1>
            <p class="club-tagline">Preparing Future Marketers</p>
        </div>

        <div class="club-intro">
            <p>
                Write a short introduction about your club here. Tell visitors who you are,
                what you do and what makes the club special.
            </p>
        </div>

        <!-- Wrapper observes the scroll; the cards inside slide in -->
        <div class="club-cards"
             x-data="{ shown: false }"
             x-intersect.once.threshold.15="shown = true">

            <div class="club-card from-left" :class="{ 'visible': shown }">
                <h3>Our Mission</h3>
                <p>To unite and prepare student marketers at DeKUT and beyond through practical learning, industry networking and leadership opportunities, grounded in integrity and professionalism.</p>
            </div>

            <div class="club-card from-right" :class="{ 'visible': shown }">
                <h3>Our Vision</h3>
                <p>To be the leading student marketing community at DeKUT and beyond, giving members the skills, networks and opportunities to turn their ideas into careers and ventures.</p>
            </div>

        </div>

        <div class="club-waves" aria-hidden="true">
    <svg viewBox="0 0 2880 200" preserveAspectRatio="none">
        <path class="wave wave-1" d="M0,70 C240,10 480,10 720,70 C960,130 1200,130 1440,70 C1680,10 1920,10 2160,70 C2400,130 2640,130 2880,70 L2880,200 L0,200 Z"/>
        <path class="wave wave-2" d="M0,100 C240,40 480,40 720,100 C960,160 1200,160 1440,100 C1680,40 1920,40 2160,100 C2400,160 2640,160 2880,100 L2880,200 L0,200 Z"/>
        <path class="wave wave-3" d="M0,135 C240,95 480,95 720,135 C960,175 1200,175 1440,135 C1680,95 1920,95 2160,135 C2400,175 2640,175 2880,135 L2880,200 L0,200 Z"/>
    </svg>
</div>
    </section>

  <!-- 2. LEADERSHIP -->
<section class="people">

    <div class="section-heading">
        <span class="section-label">Leadership</span>
        <h2>Meet The People Behind The Club</h2>
    </div>

    <div class="people-grid"
         x-data="{ shown: false }"
         x-intersect.once.threshold.15="shown = true">

        <article class="profile-card from-left" :class="{ 'visible': shown }">
            <div class="profile-photo">
                <img src="{{ asset('Images/doc.jpg') }}" alt="Dr. Lydia Mwai">
            </div>
            <div class="profile-info">
                <span class="profile-role">Head of Marketing Strategy Implementation</span>
                <h3>Dr. Lydia Mwai</h3>
                <p>A short bio goes here.</p>
            </div>
        </article>

        <article class="profile-card from-right" :class="{ 'visible': shown }">
            <div class="profile-photo">
                <img src="{{ asset('Images/slide4.jpg') }}" alt="Ms. Jane Winny">
            </div>
            <div class="profile-info">
                <span class="profile-role">Assistant Registrar Marketing Department</span>
                <h3>Ms. Jane Winny</h3>
                <p>A short bio goes here.</p>
            </div>
        </article>

        <article class="profile-card from-left" :class="{ 'visible': shown }">
            <div class="profile-photo">
                <img src="{{ asset('Images/doc.jpg') }}" alt="Ms. Lilian Mboya">
            </div>
            <div class="profile-info">
                <span class="profile-role">Administrative Assistant</span>
                <h3>Ms. Lilian Mboya</h3>
                <p>A short bio goes here.</p>
            </div>
        </article>

        <article class="profile-card from-right" :class="{ 'visible': shown }">
            <div class="profile-photo">
                <img src="{{ asset('Images/slide4.jpg') }}" alt="Mr. Titus Kibagendi">
            </div>
            <div class="profile-info">
                <span class="profile-role">Administrative Assistant</span>
                <h3>Mr. Titus Kibagendi</h3>
                <p>A short bio goes here.</p>
            </div>
        </article>

    </div>
</section>

<!-- 3. STUDENT LEADERSHIP -->
<section class="people">

    <div class="section-heading">
        <span class="section-label">Student Leadership</span>
        <h2>Meet The Student Leaders</h2>
    </div>

    <div class="people-grid"
         x-data="{ shown: false }"
         x-intersect.once.threshold.15="shown = true">

        <article class="profile-card from-left" :class="{ 'visible': shown }">
            <div class="profile-photo">
                <img src="{{ asset('Images/slide4.jpg') }}" alt="Lilian Favor">
            </div>
            <div class="profile-info">
                <span class="profile-role">President</span>
                <h3>Lilian Favor</h3>
                <p>Bsc. Geospatial Information Science & Remote Sensing </p>
            </div>
        </article>

        <article class="profile-card from-right" :class="{ 'visible': shown }">
            <div class="profile-photo">
                <img src="{{ asset('Images/Miguel Job.jpg.jpeg') }}" alt="Miguel Job">
            </div>
            <div class="profile-info">
                <span class="profile-role">Vice President Administration, Finance and Operations</span>
                <h3>Miguel Job</h3>
                <p>BSc.Mechanical Engineering</p>
            </div>
        </article>

        <article class="profile-card from-left" :class="{ 'visible': shown }">
            <div class="profile-photo">
                <img src="{{ asset('Images/Stachys Kanana.jpg.jpeg') }}" alt="Stachys Kanana">
            </div>
            <div class="profile-info">
                <span class="profile-role">Vice President Communications, Membership and Programs</span>
                <h3>Stachys Kanana</h3>
                <p> Bachelor of Commerce </p>
            </div>
        </article>

        <article class="profile-card from-right" :class="{ 'visible': shown }">
            <div class="profile-photo">
                <img src="{{ asset('Images/Irene Wothaya.jpeg') }}" alt="Irene Wothaya">
            </div>
            <div class="profile-info">
                <span class="profile-role">Treasurer</span>
                <h3>Irene Wothaya</h3>
                <p>Bachelor of Purchasing and Supplies Management.</p>
            </div>
        </article>

        <article class="profile-card from-left profile-card--winnfred" :class="{ 'visible': shown }">
            <div class="profile-photo">
                <img src="{{ asset('Images/Winnfred Mumo.jpg.jpeg') }}" alt="Winnfred Mumo">
            </div>
            <div class="profile-info">
                <span class="profile-role">General Secretary</span>
                <h3>Winnfred Mumo</h3>
                <p>Bsc. Information technology. </p>
            </div>
        </article>

        <article class="profile-card from-right" :class="{ 'visible': shown }">
            <div class="profile-photo">
                <img src="{{ asset('Images/Michelle Chumba.jpg.jpeg') }}" alt="Michelle Chumba">
            </div>
            <div class="profile-info">
                <span class="profile-role">Organizing Secretary</span>
                <h3>Michelle Chumba</h3>
                <p>Bsc. Nursing </p>
            </div>
        </article>

        <article class="profile-card from-left" :class="{ 'visible': shown }">
            <div class="profile-photo">
                <img src="{{ asset('Images/Caleb Chesebe.jpg.jpeg') }}" alt="Caleb Chesebe">
            </div>
            <div class="profile-info">
                <span class="profile-role">Recruitment and Welfare Manager</span>
                <h3>Caleb Chesebe</h3>
                <p> BSc. Telecommunications and Information Engineering.</p>
            </div>
        </article>

        <article class="profile-card from-right profile-card--erastus" :class="{ 'visible': shown }">
            <div class="profile-photo">
                <img src="{{ asset('Images/Erastus Bore.jpg.jpeg') }}" alt="Erastus Bore">
            </div>
            <div class="profile-info">
                <span class="profile-role">Social Media and Digital Communication Manager</span>
                <h3>Erastus Bore</h3>
                <p>BSc Telecommunications and Information Engineering.</p>
            </div>
        </article>

        <article class="profile-card from-left" :class="{ 'visible': shown }">
            <div class="profile-photo">
                <img src="{{ asset('Images/Fiona Moraa.jpg.jpeg') }}" alt="Fiona Moraa">
            </div>
            <div class="profile-info">
                <span class="profile-role">Auditor</span>
                <h3>Fiona Moraa</h3>
                <p> Institue of Tourism and Hospitality Management.</p>
            </div>
        </article>

    </div>
</section>

</x-frontend-layout>