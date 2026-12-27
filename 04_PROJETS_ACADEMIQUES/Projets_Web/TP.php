<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
      echo "Bonjour <br>";
      $var1 = "Azimut";
      echo "Bonjour".$var1;
      $note=0;

      switch($note){
          case 0:
            echo "Vraiment nul"; break;
          case 5:
            echo "cas 5"; break;
          case 7:
            echo "cas 7"; break;
          case 10:
            echo "cas 10"; break;
          case 12:
            echo "cas 0"; break;
          case 16:
            echo "cas 0"; break ;   
         case 20:
            echo "cas 0"; break  ;
         default: echo"Desolé, je n'ai pas de message à afficher pour cette note ";
      }      
      $prenom=array('François', 'Michel', 'Nicole', 'Veronique', 'Benoit');
      for($numero=0; $numero<5; $numero++ ){
        echo $prenom[$numero].'<br>';
      }
      $coordonnees=array('prenom'=> 'Fracois','nom'=> 'Samori', 'adresse'=> '100Enteecomplexe', 'ville'=> 'SOA');
      foreach($coordonnees as $element){
        echo $element.'<br>';
      }
      
    ?>
</body>
</html>