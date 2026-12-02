<?php ob_start() ?>

<section>
    <h2>Modifier coachs</h2>
	<article class="formulaireAjout">
		<div class="formulaire">
			<form action="" method="post">
				<div class="Nom">
					<label for="name">Nom Complet</label>
					<input type="text" class="name" name="name" value="<?= $coach['full_name'] ?>">
					<?php if(isset($messageErreur) && array_key_exists('textVide', $messageErreur)): ?>
						<p><?= $messageErreur['textVide'] ?></p>
					<?php endif ?>
				</div>
				<div>
					<label for="speciality">Spécialitée :</label>
					<select name="spe" id="speciality" sel>
						<option value="">--Veuillez choisir une option--</option>
						<option value="Box" <?php if($coach['specialty'] == 'Box'):?> selected <?php endif ?>>Box</option>
						<option value="Yoga" <?php if($coach['specialty'] == 'Yoga'):?> selected <?php endif ?>>Yoga</option>
						<option value="Cardio" <?php if($coach['specialty'] == 'Cardio'):?> selected <?php endif ?>>Cardio</option>
						<option value="Football" <?php if($coach['specialty'] == 'Football'):?> selected <?php endif ?>>Football</option>
					</select>
					<?php if(isset($messageErreur) && array_key_exists('speVide', $messageErreur)): ?>
						<p><?= $messageErreur['speVide'] ?></p>
					<?php endif ?>
				</div>
				<button type="submit">+ Modifier</button>
			</form>
		</div>
	</article>
</section>











<?php
render('default', true, [
	'title' => 'modifier',
	'css' => 'index',
	'content' => ob_get_clean(),
]);
?>