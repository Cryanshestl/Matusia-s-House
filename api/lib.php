<?php
  // start session
  session_start();

  /**
   * execute sql query, and return result as associative array
   */
  function query($sql, $parameters=[]){
      require __DIR__ . '/config.php';
      $charset = 'utf8mb4';
      try{
          $pdo = new PDO("mysql:host={$DB_HOST};dbname={$DB_NAME};charset={$charset}", $DB_USER, $DB_PASS);
          $stmt = $pdo->prepare($sql);
          foreach($parameters as $nam=>$val){
              $stmt->bindValue(":{$nam}", $val, PDO::PARAM_STR);
          }
          $stmt->execute();
          $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
          unset($pdo);
      }
      catch(PDOException $e){
          die("SQL ERROR: " . $e->getMessage());
          $result = false;
      }
      return $result;
  }

  /**
   * logout current user
   */
  function logout(){
      if(isset($_SESSION)){
          $_SESSION = array();
          if (ini_get("session.use_cookies")) {
              $params = session_get_cookie_params();
              setcookie(session_name(), '', time() - 42000,
                  $params["path"], $params["domain"],
                  $params["secure"], $params["httponly"]
              );
          }
          session_destroy();
      }
  }

  /**
   * login user and set user info in $_SESSION
   */
  function login($user,$password){
      $_SESSION = array();
      $sql="select * from user where username=:user and password=:password";
      $parameters=['user'=>$user, 'password'=>$password];
      $results = query($sql, $parameters);
      if(count($results)!=0){
          $_SESSION['user']  = $results[0]['username'];
          $_SESSION['user_type'] = $results[0]['user_type_id'];
          return true;
      }else{
          return false;
      }
  }

  function isLoggedIn(){
      if(isset($_SESSION['user'])) return true; else return false;
  }

  function isAdmin(){
      if(isset($_SESSION['user_type']) && $_SESSION['user_type'] == 2) return true; else return false;
  }


//New functions

    function countElements($table){
        if ($table == "type") {
            $sql="select id from dish_types";
        }
        else {
            $sql="select dish_id from dish";
        }
        $parameters=[];
        $results = query($sql, $parameters);
        return count($results);

          
    } 



    function getDishType ($dish_id) {
        $sql="select dish_type from dish where dish_id =:dish_id";
        $parameters=['dish_id'=>$dish_id];
        $results = query($sql, $parameters);
        //var_dump($results);
        return $results[0]['dish_type'] ?? null;
    };

    function getName ($dish_id) {
        $sql="select name from dish where dish_id =:dish_id";
        $parameters=['dish_id'=>$dish_id];
        $results = query($sql, $parameters);
        return $results[0]['name'] ?? null;
        //validRes($result);
    };

    function getDesc ($dish_id) {
        $sql="select `desc` from dish where dish_id =:dish_id";
        $parameters=['dish_id'=>$dish_id,];
        $results = query($sql, $parameters);
        return $results[0]['desc'] ?? null;
        //validRes($result);
    };

    function getPrice ($dish_id) {
        $sql="select price from dish where dish_id =:dish_id";
        $parameters=['dish_id'=>$dish_id];
        $results = query($sql, $parameters);
        return $results[0]['price'] ?? null;
        //validRes($result);
    };

    function isVegan ($dish_id) {
        $sql="select is_vegan from dish where dish_id =:dish_id";
        $parameters=['dish_id'=>$dish_id];
        $results = query($sql, $parameters);
        if ($results[0]['is_vegan'] == 1) {
            return true;
        }
        else {
            //var_dump($results[0]['is_vegan']);
            return false;
        }
    };

    function getDishTypeName ($dishType_id) {
        $sql="select name from dish_types where id =:dishType_id";
        $parameters=['dishType_id'=>$dishType_id];
        $results = query($sql, $parameters);
        return $results[0]['name'] ?? null;
    };