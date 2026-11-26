<x-frontend-layout>

<div x-data="horizontalPage" class="hpage">
    <div x-ref="sticky" class="hpage__sticky">
        <div x-ref="track" class="hpage__track">

            <div class="hpage__panel"><div class="hpage__inner">

                <div class="hero-intro text-white text-center py-36 flex flex-col justify-center"
                    style="--hero-img: url('{{ asset('Images/hero.jpg') }}');">

                    <div class="hero-intro__bg" aria-hidden="true"></div>
                    <div class="hero-intro__shade" aria-hidden="true"></div>

                    <div class="hero-intro__mask py-36 flex flex-col justify-center" aria-hidden="true">
                        <div class="w-5/6 mx-auto">
                            <h1 class="md:text-8xl lg:text-9xl md:w-full mx-auto sm:text-5xl text-4xl font-extrabold text-left md:px-6 leading-tight"
                                style="font-family: 'Poppins', sans-serif; font-weight: 800;">
                                Shaping the DeKUT Story
                            </h1>
                            <p class="invisible w-full md:text-2xl text-lg text-left mt-10 md:mt-16 md:px-6 tracking-wide">
                                Marketing Department, Dedan Kimathi University of Technology
                            </p>
                        </div>
                    </div>

                    <div class="hero-intro__content w-5/6 mx-auto">
                        <h1 class="drop-shadow-lg md:text-8xl lg:text-9xl md:w-full mx-auto sm:text-5xl text-4xl font-extrabold text-left md:px-6 leading-tight"
                            style="font-family: 'Poppins', sans-serif; font-weight: 800;">
                            Shaping the DeKUT Story
                        </h1>
                        <p class="drop-shadow-lg w-full md:text-2xl text-lg text-left mt-10 md:mt-16 md:px-6 tracking-wide"
                            style="font-family: 'Poppins', sans-serif; font-weight: 500;">
                            Marketing Department, Dedan Kimathi University of Technology
                        </p>
                    </div>
                </div>

            </div></div>
            <div class="hpage__panel"><div class="hpage__inner">

                <div class="grow flex flex-col justify-center relative overflow-hidden py-20 md:py-28 bg-gradient-to-br from-green-900 via-green-800 to-green-700 text-white text-center">

                    @php
                        // Put your Images in public/Images/community/ and edit this list
                        $csImages = [
                            asset('Images/slide.jpg'),
                            asset('Images/slide1.jpg'),
                            asset('Images/slide3.JPG'),
                             asset('Images/slide5.jpg'),
                            asset('Images/slide6.JPG'),
                             asset('Images/slide7.jpg'),
                              asset('Images/slide8.JPG'),
                              asset('Images/slide9.JPG'),
                              asset('Images/slide10.jpg'),
                        ];

                        $csColumns = [
                            ['dir' => 'up',   'imgs' => $csImages, 'extra' => false],
                            ['dir' => 'down', 'imgs' => array_reverse($csImages), 'extra' => false],
                            ['dir' => 'up',   'imgs' => array_merge(array_slice($csImages, 2), array_slice($csImages, 0, 2)), 'extra' => true],
                        ];
                    @endphp

                    <!-- Scrolling image background -->
                    <div class="cs-bg" aria-hidden="true">
                        @foreach ($csColumns as $csCol)
                            <div class="cs-col {{ $csCol['extra'] ? 'cs-col--extra' : '' }}">
                                <div class="cs-track cs-track--{{ $csCol['dir'] }}">
                                    @for ($csPass = 0; $csPass < 2; $csPass++)
                                        @foreach ($csCol['imgs'] as $csImg)
                                           <img src="{{ $csImg }}" alt="" loading="lazy" decoding="async">
                                        @endforeach
                                    @endfor
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Green overlay so text stays readable -->
                    <div class="cs-overlay"></div>

                    <!-- Decorative circles -->
                    <div class="absolute -top-24 -left-24 w-72 h-72 rounded-full bg-white/10 blur-2xl" style="z-index:2;"></div>
                    <div class="absolute -bottom-32 -right-24 w-96 h-96 rounded-full bg-amber-300/10 blur-3xl" style="z-index:2;"></div>

                    <div class="cs-content relative z-10 w-5/6 md:w-4/6 mx-auto">

                        <div>
                            <span class="inline-block mb-6 px-4 py-1 rounded-full border border-white/30 bg-white/10 text-sm tracking-widest uppercase font-semibold"
                                style="font-family: 'Poppins', sans-serif;">
                                Our Community
                            </span>
                        </div>

                        <div>
                            <h2 class="text-3xl md:text-5xl lg:text-6xl font-extrabold leading-tight drop-shadow-lg"
                                style="font-family: 'Poppins', sans-serif;">
                                Join the Circle of Visionaries,
                                <span class="text-amber-300">Where You Truly Belong.</span>
                            </h2>
                        </div>

                        <div>
                            <p class="mt-6 text-lg md:text-xl text-green-50/90 max-w-2xl mx-auto"
                                style="font-family: 'Poppins', sans-serif;">
                                Join our community that is focused on the future of technology: today,
                                tomorrow, and forever.
                            </p>
                        </div>

                        <div>
                            <div class="mt-12 flex gap-4 md:gap-6 md:flex-row flex-col items-center justify-center">

                                <!-- Main button -->
                                <a href="mailto:marketing@dkut.ac.ke?subject=Contact%20Us&body=Please%20write%20your%20message%20here."
                                    class="group flex items-center gap-3 rounded-full bg-white text-green-800 font-bold px-8 py-3 text-lg shadow-lg hover:bg-amber-300 hover:-translate-y-1 transition-all duration-300">
                                    <i class="fa-solid fa-envelope"></i>
                                    Contact Us
                                    <i class="fa-solid fa-angle-right group-hover:translate-x-1 transition-transform"></i>
                                </a>

                                <!-- Secondary buttons -->
                                <a href="/infohub"
                                    class="group flex items-center gap-3 rounded-full border-2 border-white/70 font-bold px-8 py-3 text-lg hover:bg-white hover:text-green-800 hover:-translate-y-1 transition-all duration-300">
                                    <i class="fa-solid fa-circle-info"></i>
                                    Infohub
                                    <i class="fa-solid fa-angle-right group-hover:translate-x-1 transition-transform"></i>
                                </a>

                                <a href="/newsletters"
                                    class="group flex items-center gap-3 rounded-full border-2 border-white/70 font-bold px-8 py-3 text-lg hover:bg-white hover:text-green-800 hover:-translate-y-1 transition-all duration-300">
                                    <i class="fa-solid fa-newspaper"></i>
                                    Newsletters
                                    <i class="fa-solid fa-angle-right group-hover:translate-x-1 transition-transform"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

            </div></div>

            <div class="hpage__panel"><div class="hpage__inner">

                <section class="md:w-3/4 w-full mx-auto bg-white md:p-6 p-3">
                    <div class="flex flex-col md:flex-row md:gap-8">
                        <div class="mx-auto space-y-6 my-10 w-1/2">
                            <h2 class="text-green-800 font-bold text-4xl">
                                DeKUT is more than certificates.
                            </h2>
                            <p class="">
                                At DeKUT (Dedan Kimathi University of Technology), we believe
                                education is more than just earning a certificate—it's about shaping
                                a future of innovation, leadership, and real-world impact. Our
                                programs emphasize practical skills, creativity, and critical
                                thinking, ensuring our graduates are prepared to excel in today's
                                competitive landscape. At DeKUT, education is a transformative
                                journey, not just a destination.
                            </p>
                        </div>

                        <div class="shadow-lg mx-auto rounded-xl hidden md:block my-10 w-1/2">
                            <iframe width="560" height="315"
                                src="https://www.youtube.com/embed/1Y9X3dZMYZk?si=QjFa61fhcwMi1ThF" frameborder="0"
                                allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture"
                                allowfullscreen></iframe>
                        </div>
                    </div>

                    <div class="mx-auto flex flex-col md:flex-row md:gap-8">
                        <div class="w-1/2 flex flex-col lg:flex-row gap-4">
                            <div
                                class="shadow-lg p-3 w-1/2  lg:block md:flex-col bg-green-800 text-white text-center font-bold md:text-4xl md:items-center md:justify-center h-full">
                                6th
                                <p class="text-white text-sm font-semibold py-4">
                                    Among universities in Kenya based on a meta-ranking aggregation
                                </p>
                            </div>

                            <div
                                class="shadow-lg w-1/2 p-3  lg:block md:flex-col bg-amber-300 text-green-900 text-center md:text-4xl md:items-center md:justify-center h-full">
                                <p class="font-semibold">approx. 7,000 students​</p>
                                <p class="text-green-900 text-sm py-4 font-semibold">
                                    Dedan Kimathi University of Technology (DeKUT) stands out as a hub of academic excellence and
                                    innovation in Kenya. Ranked 6th nationally and boasting an impressive global ranking of **#1124
                                    in Natural Sciences** (specifically in Earth and Environmental Science) according to the *Nature

                                </p>
                            </div>
                        </div>

                        <div class="shadow-lg  mx-auto border border-red-600 p-4 space-y-4 w-1/2">
                            <h3 class="text-2xl font-bold text-green-800">
                                How much do you know about our Campus?
                            </h3>
                            <p class="">
                                Dedan Kimathi University of Technology (DeKUT) is a leading public institution in Kenya, renowned
                                for its commitment to quality education, innovation, and technological advancement. Located in Nyeri
                                County, DeKUT offers a vibrant academic environment surrounded by the serene landscapes of Central
                                Kenya.
                            </p>

                            <div class="flex md:flex-row flex-col gap-4 items-center justify-center">
                                {{-- <button
                                    class="px-3 py-6  bg-green-800 text-white font-bold hover:bg-yellow-400 hover:border hover:border-green-800 hover:text-green-800">
                                    More About DeKUT <i class="fa-solid fa-angle-right"></i>
                                </button> --}}
                                {{-- <button class="px-3 py-6 bg-green-800 text-white font-bold hover:bg-white hover:text-green-800">
                                    More About DeKUT <i class="fa-solid fa-angle-right"></i>
                                </button> --}}
                            </div>
                        </div>
                    </div>

                    <div class="mx-auto shadow-lg flex flex-col space-y-4 md:flex-row md:gap-8 mt-10">
                        <div
                            class="mx-auto w-1/2 p-8 h-80 text-green-900 flex items-center justify-center flex-col bg-amber-300 shadow-lg">
                            <h3 class="text-3xl text-center font-bold p-4">CAMPUS VISITS</h3>

                            <p class="px-4 text-justify mb-4">
                                High school students visit our campus for a guided tour. They
                                explore labs, interact with lecturers, and learn about our courses.
                                These visits are led by our Marketing Champions, and we ensure that
                                students gain valuable insights into university life and academic
                                opportunities.
                            </p>
                        </div>
                        <div class="mx-auto  shadow-lg w-1/2 bg-green-800 flex flex-col items  text-white center justify-center">
                            <h3 class="text-3xl font-bold text-center p-4">SCHOOL OUTREACHS</h3>
                            <p class="px-4 text-justify">
                                Our Marketing Champions visit high schools to motivate students,
                                share their journey, and guide them on courses offered at our
                                university. We organize motivational talks, career guidance
                                workshops, and Q&A sessions to help students make informed decisions
                                about their future careers.
                            </p>
                        </div>
                    </div>
                </section>

            </div></div>

            {{-- ============ PANEL 4: Education for the Bold ============ --}}
            <div class="hpage__panel"><div class="hpage__inner">

               <section class="shadow-lg grow w-full mx-auto py-20 bg-green-800 flex items-center justify-center flex-col overflow-hidden">
                    <h2 class="reveal reveal-left text-white text-4xl font-bold md:p-8 p-4 text-center">
                        Education for the Bold and Drive. <br />
                        Innovate, Achieve, Excel
                    </h2>
                    <p class="reveal reveal-right text-white text-center w-3/4 mx-auto p-4" style="--reveal-delay: 200ms;">
                        At DeKUT, we believe that education is not just about gaining knowledge;
                        it’s about creating leaders, innovators, and change-makers who redefine
                        success. Our commitment to excellence empowers students with the skills,
                        confidence, and creativity to shape their future and impact the world.
                        With state-of-the-art facilities and a focus on research, innovation,
                        and holistic growth, DeKUT ensures you don't just earn a degree—you
                        embark on a transformative journey towards unparalleled success.
                    </p>

                    {{-- <button
                        class="bg-green-400 rounded-xl text-green-800 hover:bg-white px-8 py-3 text-xl mt-6 font-semibold transition-all">
                        Our Luminaries <i class="fa-solid fa-angle-right"></i>
                    </button>
                    <p class="text-sm font-semibold text-white mt-4 pb-8">
                        View the list our academic pride
                    </p> --}}
                </section>

            </div></div>

            {{-- ============ PANEL 5: Experience DeKUT Marketing + Champions ============ --}}
            <div class="hpage__panel"><div class="hpage__inner">

                <section class="shadow-lg md:w-3/4 w-full mx-auto my-12 rounded-xl bg-white">
                    <div class="py-8 px-6 md:px-12 flex flex-col md:flex-row items-center gap-8 text-green-600">

                        <!-- Text -->
                        <div class="md:w-1/2 text-center md:text-left space-y-6">
                            <h3 class="text-3xl font-bold">Experience DeKUT Marketing</h3>
                            <p>
                                The marketing team at DeKUT is a dynamic group of professionals
                                dedicated to showcasing the university's excellence, innovation, and
                                community impact. With a strategic focus on creativity, research-based
                                promotion, and audience engagement, they ensure the institution's
                                values and achievements resonate locally and globally.
                            </p>
                        </div>

                        <!-- Image -->
                        <div class="md:w-1/2 w-full">
                            <img src="{{ asset('Images/champion.jpg') }}"
                                alt="DeKUT marketing champions"
                                class="w-full h-64 md:h-80 object-cover shadow-lg">
                        </div>
                    </div>

                    <div class="border  border-green-800 w-10/12 mx-auto bg-white text-green-800 mt-20">
                        <h3
                            class="-mt-6 mb-10 w-1/3  mx-auto text-white bg-green-800 px-8 py-4 md:text-2xl font-bold text-center">
                            OUR CHAMPIONS
                        </h3>

                        <div class="max-w-4xl mx-auto text-center overflow-hidden px-4">
                            <h2 class="text-green-600 text-2xl font-bold mb-6">
                                About the Marketing Student Volunteer Program
                            </h2>

                            <div class="mb-4" data-slide="left">
                                <p>
                                    In collaboration with the Dedan Kimathi University of Technology's
                                    Marketing Department, the Marketing Students Association has
                                    established a volunteer program that has significantly boosted
                                    participation and skill development within the club.
                                </p>
                            </div>

                            <div class="mb-4" data-slide="right">
                                <p>
                                    For the period December 2023 - October 2024, the initiative
                                    successfully engaged 50 volunteers, providing them with valuable
                                    practical experience in marketing. This program not only equipped
                                    participants with essential marketing skills but also attracted
                                    students from various disciplines, fostering a diverse and inclusive
                                    learning environment.
                                </p>
                            </div>

                            <div data-slide="left">
                                <p>
                                    In our efforts to foster a culture of mentorship and professional
                                    development, the Marketing Students Association of DeKUT has
                                    implemented a range of strategic measures and activities aimed at
                                    increasing participation in our mentorship club. Recognizing the
                                    importance of nurturing young marketers, we have actively sought to
                                    create an engaging, value-driven environment that attracts and
                                    retains members.
                                </p>
                            </div>
                        </div>

                        <!-- Club Info Section -->
                        <section class="shadow-lg py-10 px-6 text-center bg-white">
                            <div class="max-w-4xl mx-auto overflow-hidden px-4">
                                <h2 class="text-green-600 text-2xl font-bold mb-6">
                                    About the Marketing Students Association
                                </h2>

                                <div class="mb-4" data-slide="right">
                                    <p>
                                        The Marketing Students Association of Dedan Kimathi University of
                                        Technology is a dynamic and award-winning club that serves as a
                                        hub for students passionate about marketing and those keen on
                                        expanding their knowledge in the field.
                                    </p>
                                </div>

                                <div data-slide="left">
                                    <p>
                                        Officially registered under the Marketing Society of Kenya, the
                                        association fosters a community of like-minded individuals and
                                        offers a range of strategic measures and activities aimed at
                                        increasing participation and professional development in its
                                        mentorship programs.
                                    </p>
                                </div>
                            </div>
                            <div class="-mb-16">
                                <button
                                    class="mt-10 text-xl  bg-green-800 text-white font-bold px-6 py-3 hover:text-green-800 hover:bg-green-400 transition-all">
                                    Join Us to Find Your Future Experiences!
                                </button>
                            </div>
                        </section>
                    </div>
                </section>

            </div></div>

        </div>

    </div>
</div>

</x-frontend-layout>