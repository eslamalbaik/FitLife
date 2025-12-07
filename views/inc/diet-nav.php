 <!-- Diet Navigation -->
 <section class="diet-nav">
        <div class="container">
            <a href="<?= route("vegan-plans"); ?>" class="diet-nav-item <?= is_route("vegan-plans") ? "active" : ""; ?>">Vegan</a>
            <a href="<?= route("keto-plans"); ?>" class="diet-nav-item <?= is_route("keto-plans") ? "active" : ""; ?>">Keto</a>
            <a href="<?= route("mediterranean-plans"); ?>" class="diet-nav-item <?= is_route("mediterranean-plans") ? "active" : ""; ?>">Mediterranean</a>
            <a href="<?= route("low-carb-plans"); ?>" class="diet-nav-item <?= is_route("low-carb-plans") ? "active" : ""; ?>">Low-Carb</a>
        </div>
    </section>