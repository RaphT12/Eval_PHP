<?php ob_start() ?>

<section>
	<h2>Coachs</h2>
	<div class="boutonAjouter">
		<a href="ajouterCoach">Ajouter</a>
	</div>
	<article class="listeCoach">
		<table>
			<tr>
				<th>Nom</th>
				<th>Spécialité</th>
				<th>Action</th>
			</tr>
			<?php foreach($coachs as $coach): ?>
				<tr>
					<td><?= $coach['full_name'] ?></td>
					<td><?= $coach['specialty'] ?></td>
					<td><a href="modifierCoach?id=<?= $coach['id'] ?>">modifier</a><a href="">supprimer</a></td>
				</tr>
			<?php endforeach ?>
		</table>
	</article>
</section>






<?php
render('default', true, [
	'title' => 'Acceuil',
	'css' => 'index',
	'content' => ob_get_clean(),
]);
?>