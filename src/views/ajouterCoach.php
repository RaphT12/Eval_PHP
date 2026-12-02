<?php ob_start() ?>

<section>
	<h2>Coachs</h2>
	<article class="formulaireAjout">
		<div class="formulaire">
			<form action="" method="post">
				<div class="Nom">
					<label for="name">Nom Complet</label>
					<input type="text" class="name" name="name">
					<?php if(isset($messageErreur) && array_key_exists('textVide', $messageErreur)): ?>
						<p><?= $messageErreur['textVide'] ?></p>
					<?php endif ?>
				</div>
				<div>
					<label for="speciality">Spécialitée :</label>
					<select name="spe" id="speciality">
						<option value="">--Veuillez choisir une option--</option>
						<option value="Box">Box</option>
						<option value="Yoga">Yoga</option>
						<option value="Cardio">Cardio</option>
						<option value="Football">Football</option>
					</select>
					<?php if(isset($messageErreur) && array_key_exists('speVide', $messageErreur)): ?>
						<p><?= $messageErreur['speVide'] ?></p>
					<?php endif ?>
				</div>
				<button type="submit">+ Ajouter</button>
			</form>
		</div>
	</article>
</section>

<?php
render('default', true, [
	'title' => 'Ajouter',
	'css' => 'index',
	'content' => ob_get_clean(),
]);
?>