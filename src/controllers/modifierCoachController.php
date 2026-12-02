<?php

use Models\Coach;

$coach = new Coach;
$messageErreur = [];
$coachid = [];

if($_GET['id'] == ''){
    redirectTo("/");
}else{
    $idCoach = $_GET['id'];
    $coach->setId($idCoach);
    $coachid = $coach->getById();
}


if(empty($_POST['name']) && empty($_POST['spe'])){
	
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
		$coach->UpdateById();
        redirectTo('/');
	}
}






render('modifierCoach', false, [
	'messageErreur' => $messageErreur,
	'coach' => $coachid 
]);