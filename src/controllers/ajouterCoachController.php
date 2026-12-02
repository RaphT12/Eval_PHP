<?php


use Models\Coach;

$coach = new Coach();
$messageErreur = [];

if(empty($_POST['name']) && empty($_POST['spe'])){
	$messageErreur['rien'] = "Vous n'avez rien remplie";
}else{

    try{
        $coach->setFullName($_POST['name']);
    }catch(\Exception $e){
        $messageErreur['textVide'] = $e->getMessage();
    }

    try{
        $coach->setspeciality($_POST['spe']);
    }catch(\Exception $e){
        $messageErreur['speVide'] = $e->getMessage();
    }

	if(empty($messageErreur)){
		$coach->setFullName($_POST['name']);
		$coach->setspeciality($_POST['spe']);
		$coach->newCoach();
        redirectTo('/');
	}
}


render('ajouterCoach', false, [
	'messageErreur' => $messageErreur,
]);
