<!doctype html>
<html lang="en">

<?php include "../components/header.php" ?>

<body>

    <?php include "../components/nav.php"?>

    <main>
        <!-- HEADER IMG -->
        <div style="background-image: url('../gallery/browns/4.jpg'); background-position:center; background-size:cover; height: 600px; position: relative; z-index: -1; ">
            <p class="sideways-text lead h-100" style="position: absolute; top: 100px; z-index: 1; text-shadow: 0px 0px 5px black, 0px 0px 5px black, 0px 0px 10px black;"><a class="text-white"
                    style="text-decoration: none;" href="<?= BASE_URL ?>browns">Browns Beach</a> <span class="squish">-----------------------</span></p>
        </div>

        <!-- TITLE -->
        <div id="bg-wavesUD" class="p-0 m-0" style="margin-top: -80px !important; z-index: 2 !important;"></div>
        <div class="bg-rich">
            <p class="display-4 text-center feed-your-soul pb-2 text-white m-0">Our Sponsors</p>
        </div>
        <div id='bg-waves' class="m-0 p-0" style="margin-top: -5px !important; z-index: 3 !important;"></div>


        <div class="container" style="min-height: 1000px;">
            <div class="row">
                <div class="col-12">
                    <h1>The local businesses supporting YORKES<span class="text-orange">.</span>LIVE</h1>
                    <p class="lead mb-4">A big thank you to all of our sponsors! Want your business featured here? <a class="text-rich fw-bold" href="https://westburydigital.com.au/ads.php">Become a sponsor</a>.</p>
                </div>
            </div>

            <div class="row justify-content-center">
                <?php include "../components/all-sponsors.php" ?>
            </div>
        </div>
    </main>

    <?php include '../components/footer.php'?>

    <script>
    //LOGO BOUNCE
    var atPageTop = true;
    let throttleTimer;

    const throttle = (callback, time) => {
        if (throttleTimer) return;
        throttleTimer = true;
        setTimeout(() => {
            callback();
            throttleTimer = false;
        }, time);
    };

    const navEl     = document.getElementById('nav-color');
    const brandEl   = document.getElementById('brandbox');

    // Remove the class after animation ends so it can be re-triggered
    brandEl.addEventListener('animationend', () => {
        brandEl.classList.remove('bounce-anim');
    });

    function triggerBounce() {
        brandEl.classList.remove('bounce-anim');
        requestAnimationFrame(() => brandEl.classList.add('bounce-anim'));
    }

    const logobounce = () => {
        const atTop = window.scrollY === 0;

        if (!atTop && atPageTop) {
            navEl.classList.add('scrolled');
            triggerBounce();
            atPageTop = false;
        } else if (atTop && !atPageTop) {
            navEl.classList.remove('scrolled');
            triggerBounce();
            atPageTop = true;
        }
    };

    window.addEventListener("scroll", () => {
        throttle(logobounce, 250);
    });
    </script>

    <script>
    // Tooltip init — must run after deferred Bootstrap JS, so use DOMContentLoaded
    document.addEventListener('DOMContentLoaded', function() {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function(el) { return new bootstrap.Tooltip(el); });
    });
    </script>

</body>

</html>
