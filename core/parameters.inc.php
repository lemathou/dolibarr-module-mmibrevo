<?php

// Parametres du module. Source unique pour le setup et l'activation.
$arrayofparameters = array(
	'MMI_BREVO_API_URL'=>array('type'=>'string', 'enabled'=>1, 'default'=>'https://api.brevo.com/v3/transactionalSMS/sms'),
	'MMI_BREVO_API_KEY'=>array('type'=>'securekey', 'enabled'=>1),
	'MMI_BREVO_API_FROM'=>array('type'=>'string', 'enabled'=>1, 'default'=>'Dolibarr'),
	'MMI_BREVO_API_ORGANISATION_PREFIX'=>array('type'=>'string', 'enabled'=>1, 'default'=>'Dolibarr'),
);
