<?php
require 'db.php';
$services = $pdo->query("SELECT Name, Description, Price FROM services ORDER BY Price")->fetchAll();
$branches = $pdo->query("SELECT Name, Address, Phone, Hours FROM branches")->fetchAll();
require 'header.php';
?>
        <!-- Masthead-->
        <header class="masthead">
            <div class="container">
                <div class="masthead-subheading">Trusted car care at two branches in Indore</div>
                <div class="masthead-heading text-uppercase">Book your car service online</div>
                <a class="btn btn-primary btn-xl text-uppercase" href="book.php">Book a slot</a>
            </div>
        </header>

        <!-- Services and pricing (from the database)-->
        <section class="page-section" id="services">
            <div class="container">
                <div class="text-center">
                    <h2 class="section-heading text-uppercase">Services and pricing</h2>
                    <h3 class="section-subheading text-muted">Clear prices, no surprises.</h3>
                </div>
                <div class="row text-center">
                    <?php foreach ($services as $s): ?>
                        <div class="col-md-4 mb-5">
                            <span class="fa-stack fa-4x">
                                <i class="fas fa-circle fa-stack-2x text-primary"></i>
                                <i class="fas fa-wrench fa-stack-1x fa-inverse"></i>
                            </span>
                            <h4 class="my-3"><?= htmlspecialchars($s['Name']) ?></h4>
                            <p class="text-muted"><?= htmlspecialchars($s['Description']) ?></p>
                            <p class="fw-bold">₹<?= number_format($s['Price'], 2) ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- Branches (from the database)-->
        <section class="page-section bg-light" id="branches">
            <div class="container">
                <div class="text-center">
                    <h2 class="section-heading text-uppercase">Our branches</h2>
                    <h3 class="section-subheading text-muted">Two locations in Indore.</h3>
                </div>
                <div class="row justify-content-center">
                    <?php foreach ($branches as $b): ?>
                        <div class="col-md-5 mb-4">
                            <div class="card h-100 p-4 text-center">
                                <h4><?= htmlspecialchars($b['Name']) ?></h4>
                                <p class="mb-1"><?= htmlspecialchars($b['Address']) ?></p>
                                <p class="mb-1"><i class="fas fa-phone me-1"></i><?= htmlspecialchars($b['Phone']) ?></p>
                                <p class="text-muted mb-0"><?= htmlspecialchars($b['Hours']) ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- Contact-->
        <section class="page-section" id="contact">
            <div class="container text-center">
                <h2 class="section-heading text-uppercase">Contact us</h2>
                <h3 class="section-subheading text-muted">Call a branch, or book a slot online.</h3>
                <?php foreach ($branches as $b): ?>
                    <p class="text-white"><b><?= htmlspecialchars($b['Name']) ?>:</b> <?= htmlspecialchars($b['Phone']) ?></p>
                <?php endforeach; ?>
                <a class="btn btn-primary btn-xl text-uppercase mt-3" href="book.php">Book a slot</a>
            </div>
        </section>

<?php require 'footer.php'; ?>