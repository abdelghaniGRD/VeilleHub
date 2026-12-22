
<?php 
        try{
                $dbhost=getenv("DB_HOST");
                $dbname=getenv("DB_NAME");
                $dbuser = getenv("DB_USER");
                $dbpass = getenv("DB_PASSWORD");

                $pdo = new PDO("mysql:host=$dbhost;dbname=$dbname", $dbuser, $dbpass, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                
                   ]);
                
                }catch(PDOException $e)
                {
                    echo "Error : " . $e->getMessage() . "<br/>";
                    die();
                }
               
        
?>