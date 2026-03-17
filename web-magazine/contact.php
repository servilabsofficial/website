<?php
require __DIR__ . '/partials.php';
render_header('Contact');
?>

<main class="max-w-4xl mx-auto px-6 pt-16 pb-20 fade-up">
    <h1 class="text-4xl font-semibold mb-6">Contact the Studio</h1>
    <p class="text-lg text-neutral-600 mb-6">We welcome partnerships, story ideas, and reader feedback. Reach out any time.</p>
    <div class="mag-card rounded-3xl p-8">
        <form class="grid md:grid-cols-2 gap-6">
            <input class="input-field" type="text" placeholder="Name">
            <input class="input-field" type="email" placeholder="Email">
            <input class="input-field md:col-span-2" type="text" placeholder="Subject">
            <textarea class="input-field md:col-span-2" rows="5" placeholder="Message"></textarea>
            <button type="submit" class="button-primary md:col-span-2">Send message</button>
        </form>
    </div>
</main>

<?php render_footer(); ?>
