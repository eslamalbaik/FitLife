<!-- Calculator Navigation -->
<section class="calculator-nav" id="calculators">
        <div class="container">
            <a href="<?= route("bmi-calculator"); ?>" class="calculator-nav-item <?= is_route("bmi-calculator") ? "active" : ""; ?>">BMI Calculator</a>
            <a href="<?= route("calorie-calculator"); ?>" class="calculator-nav-item <?= is_route("calorie-calculator") ? "active" : ""; ?>">Calorie Calculator</a>
        </div>
</section>