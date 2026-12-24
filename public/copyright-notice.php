<!DOCTYPE html>
<html lang="ua">

<?php include('template-parts/head.php') ?>


<body>
<canvas class="grad"></canvas>
<div class="main-wrapper">
    <?php include('template-parts/generic/header.php') ?>

    <main>
        <section>
            <div class="container-main">
                <div class="get-in-touch text-page">
                    <div class="get-in-touch__heading">
                        <h1 class="section-title title-animation">
                            <?php
                            $value = 'Copyright';
                            $class = 'attention--left';
                            include('template-parts/includes/attention.php')
                            ?>
                            Notice
                        </h1>
                    </div>

                    <div class="editor-content">


                        <p>© <?php echo date('Y'); ?> ASCAN Training. All rights reserved.</p>


                        <h3>Statement/Declaration of Rights</h3>
                        <p>Subject to the provisions of this notice, this website and all its content, information, or
                            material is the copyright of ASCAN Training, together with its licensors. Accordingly, your
                            use of our website or its services does not constitute any license to use the copyright on
                            our website.</p>

                        <p>Except to the extent permitted by the applicable copyright law or ASCAN Training, any form of
                            use, reproduction, or redistribution of part of all of the content, information, or material
                            on this website in any form is hereby prohibited.</p>

                        <p>You may not, except otherwise with prior permission and express written consent by the ASCAN
                            Training, copy, download, print, extract, exploit, adapt, edit, modify, republish,
                            reproduce, rebroadcast, duplicate, distribute, or publicly display any of the content,
                            information, or material on this website for non-personal or commercial purposes, except for
                            any other use as permitted by the applicable copyright law.</p>

                        <p>You may also not transmit, host, or store any such content, information, or material in any
                            form or through any means, including but not limited to photocopying, recording, or in any
                            print, electronic or digital form, or on any other website.</p>

                        <p>However, you are permitted to copy the content, information, or material on this website for
                            personal use, educational use of individual third parties, government use, or any other use
                            permitted under the applicable copyright law while acknowledging this author ASCAN Training
                            as the source of any such content, information, or material.</p>

                        <p>Subject to our terms &amp; conditions, you are not permitted to post information or add
                            content copyrighted by third parties. Pursuant to the Digital Millennium Copyright Act
                            (DMCA), ASCAN Training will respond to takedown notices or abuse reports by copyright owners
                            to remove any abusive or infringing content on this website.</p>

                        <p>ASCAN Training will not be responsible for the quality, accuracy, completeness, or
                            appropriateness of the content, information, or material on this website.<br/>email: <a
                                    href="mailto:contact@ascantraining.com">contact@ascantraining.com</a></p>
                    </div>

                </div>
            </div>


        </section>
    </main>

    <?php include('template-parts/generic/footer.php') ?>

</div>


<?php include('template-parts/svg-container.php') ?>


<script defer src="js/app.js" type="text/javascript"></script>

</body>

</html>