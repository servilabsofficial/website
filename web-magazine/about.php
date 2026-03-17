<?php
require __DIR__ . '/partials.php';
render_header('About');
?>

<main class="max-w-4xl mx-auto px-6 pt-16 pb-20 fade-up">
    <h1 class="text-4xl font-semibold mb-6">About Lumen Magazine</h1>
    <p class="text-lg text-neutral-600 mb-6">Lumen is a modern digital magazine celebrating thoughtful design, emerging technology, and mindful living. We spotlight stories that blend elegance with insight.</p>
    <div class="grid md:grid-cols-2 gap-6">
        <div class="mag-card rounded-3xl p-6">
            <h3 class="text-xl font-semibold mb-3">Our Vision</h3>
            <p class="text-sm text-neutral-600">To create a calm, refined space where readers discover narratives that inspire and inform.</p>
        </div>
        <div class="mag-card rounded-3xl p-6">
            <h3 class="text-xl font-semibold mb-3">Our Editorial</h3>
            <p class="text-sm text-neutral-600">We work with global writers, artists, and strategists to craft immersive storytelling for modern audiences.</p>
        </div>
    </div>
</main>

<?php render_footer(); ?>
