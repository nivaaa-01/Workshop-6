<?php
include "includes/header.php"

?>



<main>
	
	<h1>Home</h1>

</main>

	<?php

		$user = 'ram';
		echo $user;

		setcookie('usr', $user, time()+3600);

		$_SESSION['logged_in'] = true;

	?>




<?php
include "includes/header.php"

?> 