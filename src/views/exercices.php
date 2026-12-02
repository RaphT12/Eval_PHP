<?php ob_start() ?>

<section>
    <h2>liste des exercices</h2>
    <article>
        <div class="bouton">
            <a href="ajouterCours">Ajouter un cours</a>
        </div>

    </article>
</section>





<?php
render('default', true, [
	'title' => 'exercice',
	'css' => 'index',
	'content' => ob_get_clean(),
]);
?>