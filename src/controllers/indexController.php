<?php

use Models\Coach;

$coach = new Coach();
$messageErreur = [];

if ($_SERVER["REQUEST_METHOD"] == "POST"){
	if(!isset($_POST['name']) && !isset($_POST['spe'])){
		$messageErreur['rien'] = "Vous n'avez rien remplie";
		redirectTo("/");
	}else{
		if($_POST['name'] == ''){
			$messageErreur['textVide'] = "Ce champs est obligatoire";
		}

		if($_POST['spe'] == ''){
			$messageErreur['speVide'] = "Ce champs est obligatoire";
		}

		if(empty($messageErreur)){
			$nomComplet = $_POST['name'];
			$specialite = $_POST['spe'];
			$coach->setFullName($nomComplet);
			$coach->setspeciality($specialite);
			$coach->newCoach();
			$messagesucces = 'coach ajouter';
		}
	}
}








render('index', false, [
	'messageErreur' => $messageErreur,
	'coachs' => $coach->getAll(),
]);
