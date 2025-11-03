<?php

/*
   $note_maths = 15;
   $note_francais = 12;
   $note_histoire_geo = 9;
   $moyenne = ($note_francais+$note_histoire_geo+$note_maths)/3;
   echo 'La moyenne est de '.$moyenne.' / 20.';

    echo '<br>';
  
   $prix_ht = 50;
   $tva = 20;
   $prix_ttc = $prix_ht + $prix_ht * ($tva/100);
   echo 'Le prix TTC du produit est de '.$prix_ttc.' €.';

   echo '<br>';

   $test = '42';
   var_dump($test);

   echo '<br>';

   $budget = 1553.89;
   $achats = 1554.76;

   if($budget > $achats){
      echo ' vous pouvez payez';
   }else{
      echo 'vous ne pouvez pas payez';
   }

   echo '<br>';

   $age = 12;

   if($age >= 18){
      echo 'vous êtes majeur';
   }else{
      echo'vous êtes mineur';
   }

   echo '<br>';

   $heure = 3;

   if($heure <= 12 && $heure > 6){
      echo'vous êtes le matin';
   }else if($heure >12 && $heure < 22){
      echo'vous êtes l après midi';
   }else{
      echo'vous êtes la nuit';
   }

   $cp = 77000;

   while ($cp <= 77514){
      //echo'code postal : '.$cp;
      $cp++;
   }

   echo '<br>';

   $tab5 = 5;

   for($i = 1;$i<=10;$i++){
      $res = $tab5*$i;
      echo "$res <BR>";
   }

   echo '<br>';

   for($i=1;$i<=5;$i++)
   {
      for($j=1;$j<=$i;$j++)
      {
         echo"$i";
      }
      echo"<br>";
   }
   echo"<br>";


   $v=0;
   while($v <= 20)
   {
      if($v == 10)
      {
         echo"<strong>$v</strong><br>";
      }else 
      {
         echo"$v<br>";
      }
      $v = $v+2;
   }

   $tab = array(
      'France' => 'Paris',
      'Allemagne' => 'Berlin',
      'Italie' => 'Rome'
   );

   foreach($tab as $t)
   {
      echo"$t<br>";
   }

   var_dump($tab);
   echo"<br>";


   $tableau = array();

   for($i=1;$i<=10;$i++)
   {
      $tableau[] = rand(0,50);
   }

   if(in_array(42,$tableau))
   {
      echo"Il y a 42";
      echo"<br>";

   }

   var_dump($tableau);

   echo"<br>";


   $pays_population = array(
      'France' => 67595000,
      'Suede' => 9998000,
      'Suisse' => 8417000,
      'Kosovo' => 1820631,
      'Malte' => 434403,
      'Mexique' => 122273500,
      'Allemagne' => 82800000,
   );
   echo '<p>Les pays suivants ont une population supérieure à 20 millions d\'habitants.</p><ul>';
   foreach($pays_population as $pays => $population) {
      if($population >= 20000000) {
	     echo '<li>'.$pays.'</li>';
      }
   }
   echo '</ul>';

   echo"<br>";


   $pays_population = array(
      'France' => 67595000,
      'Suede' => 9998000,
      'Suisse' => 8417000,
      'Kosovo' => 1820631,
      'Malte' => 434403,
      'Mexique' => 122273500,
      'Allemagne' => 82800000,
   );
   
   echo 'Il y a '.count($pays_population).' éléments dans le tableau.';

   $cocktails = array('Mojito', 'Long Island Iced Tea', 'Gin Fizz', 'Moscow mule');
   echo"<br>";

   echo $cocktails[1];
   echo"<br>";

   $personnes = array(
      'Jean' => 16,
      'Manuel' => 19,
      'André' => 66
   );
   echo 'Manuel a '.$personnes['Manuel'].' ans.';

   */


   



?>