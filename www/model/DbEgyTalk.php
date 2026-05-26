<?php

/**
 * Instans av klassen skapar en koppling till databasen egytalk
 * och tillhandahåller ett antal metoder för att hämta och manipulera data i databasen.
 * Metoder och metodnamn är bara förslag
 */
class DbEgyTalk
{
   /**
    * Används i metoder genom <code>$this->db</code>
    */
   private $db;

   /**
    * DbEgyTalk constructor.
    *
    * Skapar en koppling till databaseb egytalk
    */
   public function __construct()
   {
      // Definierar konstanter med användarinformation.
      define('DB_USER', 'egytalk');
      define('DB_PASSWORD', '12345');
      define('DB_HOST', 'mariadb');
      define('DB_NAME', 'egytalk');

      // Skapar en anslutning till MySql och databasen world
      $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8';
      $this->db = new PDO($dsn, DB_USER, DB_PASSWORD);
   }

   /**
    * Kontrollerar av användare och lösen.
    * Skapar global sessions-array med användarinformation.
    * Tidigare har metoden hetat getUser.
    *
    * @param  $userName  Användarnamn
    * @param  $passWord  Lösenord
    * @return $response  användardata eller tom [] om inloggning misslyckas
    */
   function auth($userName, $passWord)
   {
      $userName = trim(filter_var($userName, FILTER_UNSAFE_RAW));
      $response = [];

      /* Bygger upp sql frågan */
      $stmt = $this->db->prepare("SELECT * FROM user WHERE username = :user");
      $stmt->bindValue(":user", $userName);
      $stmt->execute();


      /** Kontroll att resultat finns */
      if ($stmt->rowCount() == 1) {
         // Hämtar användaren, kan endast vara 1 person
         $user = $stmt->fetch(PDO::FETCH_ASSOC);
         // Kontrollerar lösenordet, och allt ok.
         if (password_verify($passWord, $user['password'])) {
            $response['uid'] = $user['uid'];
            $response['firstname'] = $user['firstname'];
            $response['surname'] = $user['surname'];
            // Om tabeller user utökats med mail och phone
            //$response['mail'] = $user['mail'];
            //$response['phone'] = $user['phone'];
         }
      }

      return $response;
   }

   /**
    * Hämtar anvädardata från användare med secifikt användarID
    * 
    * @param  $uid      användarID
    * @return $response användardata eller tom [] om ingen anvädare hittats eller fel inträffat
    */
   function getUserFromUid($uid)
   {
      $response = [];

      /* Bygger upp sql frågan */
      $stmt = $this->db->prepare("SELECT * FROM user WHERE uid = :uid");
      $stmt->bindValue(":uid", $uid);
      $stmt->execute();


      /** Kontroll att resultat finns */
      if ($stmt->rowCount() == 1) {
         // Hämtar användaren, kan endast vara 1 person
         $user = $stmt->fetch(PDO::FETCH_ASSOC);

         $response['uid'] = $user['uid'];
         $response['firstname'] = $user['firstname'];
         $response['surname'] = $user['surname'];
         // Om tabeller user utökats med mail och phone
         //$response['mail'] = $user['mail'];
         //$response['phone'] = $user['phone'];

      }
      // Egen kod!

      return $response;
   }

   /**
    * Hämtar alla poster som gjorts på egytalk
    *
    * @return array med alla poster
    */
   function getAllPosts()
   {
      $posts = [];

      try {
         $sqlkod = "SELECT post.*, user.username, user.firstname, user.surname FROM post 
                NATURAL JOIN user ORDER BY post.date DESC";
         $stmt = $this->db->prepare($sqlkod);
         $stmt->execute();

         $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

         for ($i = 0; $i < count($posts); $i++) {
            $posts[$i]['comments'] =  $this->getComments($posts[$i]['pid']);
         }
      } catch (Exception $e) {
      }

      return $posts;
   }

   /**
    * Hämtar poster för en användare,
    * sorterade efter publiceringsdatum
    *
    * @param   $uid     användar-ID för användaren
    * @return  array    med statusuppdateringar sorterade efter datum
    */
   function getPosts($uid)
   {
      $posts = [];

      try {
         $sqlkod = "SELECT post.*, user.username, user.firstname, user.surname FROM post 
                NATURAL JOIN user WHERE user.uid = :uid ORDER BY post.date DESC";
         $stmt = $this->db->prepare($sqlkod);
         $stmt->bindValue(":uid", $uid);
         $stmt->execute();

         $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

         for ($i = 0; $i < count($posts); $i++) {
            $posts[$i]['comments'] =  $this->getComments($posts[$i]['pid']);
         }
      } catch (Exception $e) {
      }

      return $posts;
   }

   /**
    * Hämtar alla kommentarer till en post
    *
    * @param  $pid   postens ID-nummer
    * @return array  med kommentarer sorterade efter datum
    */
   function getComments($pid)
   {
      $comments = [];

      try {
         $sqlkod = "SELECT comment.*, user.username, user.firstname, user.surname FROM comment 
                NATURAL JOIN user WHERE comment.pid = :pid ORDER BY comment.date ASC";
         $stmt = $this->db->prepare($sqlkod);
         $stmt->bindValue(":pid", $pid);
         $stmt->execute();

         $comments = $stmt->fetchAll(PDO::FETCH_ASSOC);
      } catch (Exception $e) {
      }

      return $comments;
   }

   /**
    * Hämtar alla kommentarer från en användare
    *
    * @param  $uid   kommenterarens ID-nummer
    * @return array  med kommentarer sorterade efter datum
    */
   function getCommentsFromUid($uid)
   {
      $comments = [];

      try {
         $sqlkod = "SELECT comment.*, user.username, user.firstname, user.surname, post.title_txt FROM comment 
                    JOIN user ON comment.uid = user.uid JOIN post ON comment.pid = post.pid 
                    WHERE comment.uid = :uid ORDER BY comment.date ASC";
         $stmt = $this->db->prepare($sqlkod);
         $stmt->bindValue(":uid", $uid);
         $stmt->execute();

         $comments = $stmt->fetchAll(PDO::FETCH_ASSOC);
      } catch (Exception $e) {
      }

      return $comments;
   }

   /**
    *Hämtar alla vänner
    *
    *@param $uid   Användarens uid
    *@return array med vänner
    */
   function getFriends($uid)
   {
      $friends = [];

      try {
         $sqlkod = "SELECT user.uid, user.username, user.firstname, user.surname FROM friends
         JOIN user ON friends.friend_id = user.uid WHERE friends.uid = :uid AND friends.status = 'accepted'";
         $stmt = $this->db->prepare($sqlkod);
         $stmt->bindValue(":uid", $uid);
         $stmt->execute();

         $friends = $stmt->fetchAll(PDO::FETCH_ASSOC);
      } catch (Exception $e) {
      }

      return $friends;
   }

   /**
    * Hämtar alla som har skickat en vänförfrågan till användaren
    * 
    * 
    * 
    * 
    */
   function getFriendRequests($uid)
   {
      $friendsR = [];

      try {
         $sqlkod = "SELECT user.uid, user.username, user.firstname, user.surname FROM friends
         JOIN user ON friends.uid = user.uid WHERE friends.friend_id = :uid AND friends.status = 'pending'";
         $stmt = $this->db->prepare($sqlkod);
         $stmt->bindValue(":uid", $uid);
         $stmt->execute();

         $friendsR = $stmt->fetchAll(PDO::FETCH_ASSOC);
      } catch (Exception $e) {
      }

      return $friendsR;
   }

   /**
    * Hämtar alla som användaren har skickat en vänförfrågan till
    * 
    * 
    * 
    * 
    */
   function getPendingFriends($uid)
   {
      $friendsP = [];

      try {
         $sqlkod = "SELECT user.uid, user.username, user.firstname, user.surname FROM friends
         JOIN user ON friends.friend_id = user.uid WHERE friends.uid = :uid AND friends.status = 'pending'";

         $stmt = $this->db->prepare($sqlkod);
         $stmt->bindValue(":uid", $uid);

         $stmt->execute();

         $friendsP = $stmt->fetchAll(PDO::FETCH_ASSOC);
      } catch (Exception $e) {
      }

      return $friendsP;
   }

   /**
    * Hämtar alla som inte har någon form av vänskapsstatus med användaren
    * 
    * 
    * 
    * 
    */
   function getEveryoneElse($uid)
   {
      $everyoneElse = [];

      try {
         // Hämta alla användare där kopplingen till 'friends' blir NULL
         //OBS checka sqlkoden
         $sqlkod = "SELECT user.uid, user.username, user.firstname, user.surname 
                    FROM user LEFT JOIN friends ON 
                        (friends.uid = :uid AND friends.friend_id = user.uid) OR
                        (friends.friend_id = :uid AND friends.uid = user.uid)
                    WHERE user.uid != :uid AND friends.status IS NULL";

         $stmt = $this->db->prepare($sqlkod);
         $stmt->bindValue(":uid", $uid);
         $stmt->execute();

         $everyoneElse = $stmt->fetchAll(PDO::FETCH_ASSOC);
      } catch (Exception $e) {
      }

      return $everyoneElse;
   }

   function addFriend($uid, $friendID)
   {
      try {
         $sqlkod = "INSERT INTO friends(uid, friend_id, status) VALUES(:uid, :friend_id, 'pending')";
         $stmt = $this->db->prepare($sqlkod);

         $stmt->bindValue(":uid", $uid);
         $stmt->bindValue(":friend_id", $friendID);

         return $stmt->execute();
      } catch (Exception $e) {
         return false;
      }
   }

   function acceptFriendRequest($uid, $friendID)
   {
      try {
         $sqlkod = "UPDATE friends SET status = 'accepted' 
                     WHERE uid = :friend_id AND friend_id = :uid AND status = 'pending'";

         $stmt = $this->db->prepare($sqlkod);

         $stmt->bindValue(":uid", $uid);
         $stmt->bindValue(":friend_id", $friendID);

         $stmt->execute();

         if ($stmt->rowCount() > 0) {
            $sqlkod = "INSERT INTO friends (uid, friend_id, status) VALUES(:uid, :friend_id, 'accepted')";


            $stmt = $this->db->prepare($sqlkod);

            $stmt->bindValue(":uid", $uid);
            $stmt->bindValue(":friend_id", $friendID);

            return $stmt->execute();
         } else {
            return false;
         }
      } catch (Exception $e) {
         return false;
      }
   }

   function declineFriendRequest($uid, $friendID)
   {
      try {
         $sqlkod = "DELETE FROM friends WHERE uid = :friend_id AND friend_id = :uid AND status = 'pending'";
         $stmt = $this->db->prepare($sqlkod);

         $stmt->bindValue(":uid", $uid);
         $stmt->bindValue(":friend_id", $friendID);

         return $stmt->execute();
      } catch (Exception $e) {
         return false;
      }
   }

   function removeFriend($uid, $friendID)
   {
      try {
         $sqlkod = "DELETE FROM friends WHERE uid = :friend_id AND friend_id = :uid AND status = 'accepted'";
         $stmt = $this->db->prepare($sqlkod);

         $stmt->bindValue(":uid", $uid);
         $stmt->bindValue(":friend_id", $friendID);

         $stmt->execute();

         if ($stmt->rowCount() > 0) {
            $sqlkod = "DELETE FROM friends WHERE uid = :uid AND friend_id = :friend_id AND status = 'accepted'";
            $stmt = $this->db->prepare($sqlkod);

            $stmt->bindValue(":uid", $uid);
            $stmt->bindValue(":friend_id", $friendID);

            return $stmt->execute();
         } else {
            return false;
         }
      } catch (Exception $e) {
         return false;
      }
   }

   /**
    * Skapar ny samtalstråd.
    *
    * @param  $uid       Användar-ID
    * @param  $postTxt   Postat inlägg
    * @param  $postTitle Titel på postat inlägg
    * @return true       om det lyckades, annars false
    */
   function addPost($uid, $postTitle, $postTxt)
   {
      $postTxt = filter_var($postTxt, FILTER_SANITIZE_SPECIAL_CHARS);
      $postTitle = filter_var($postTitle, FILTER_SANITIZE_SPECIAL_CHARS);

      try {
         $stmt = $this->db->prepare("INSERT INTO post(uid, post_txt, date, title_txt) VALUES(:uid, :post, :date, :title)");

         $stmt->bindValue(":uid", $uid);
         $stmt->bindValue(":post", $postTxt);
         $stmt->bindValue(":date", date("Y-m-d H:i:s"));
         $stmt->bindValue(":title", $postTitle);

         return $stmt->execute();
      } catch (Exception $e) {
         return false;
      }
   }

   /**
    * Lägger till en ny kommentar till en post.
    *
    * @param  $userID    Användar-ID för den som skriver kommentaren
    * @param  $statusID  Status-ID för statusuppdatering som kommenteras
    * @param  $comment   Kommentar
    * @return true om det lyckades, annars false
    */
   function addComment($uid, $pid, $comment)
   {
      $pid = filter_var($pid, FILTER_SANITIZE_NUMBER_INT);
      $comment = filter_var($comment, FILTER_SANITIZE_SPECIAL_CHARS);

      try {
         $stmt = $this->db->prepare("INSERT INTO comment(pid, uid, comment, date) VALUES(:pid, :uid, :comment, :date)");

         $stmt->bindValue(":pid", $pid);
         $stmt->bindValue(":uid", $uid);
         $stmt->bindValue(":comment", $comment);
         $stmt->bindValue(":date", date("Y-m-d H:i:s"));

         return $stmt->execute();
      } catch (Exception $e) {
         return false;
      }
   }

   /**
    * Lägger till en ny användare
    *
    * @param  $fname   Förnamn
    * @param  $sname   Efternamn
    * @param  $user    Användarnamn
    * @param  $pwd     Lösenord
    * @return true om det lyckades, annars false
    */
   function addUser($fname, $sname, $user, $pwd)
   {
      $fname = filter_var($fname, FILTER_SANITIZE_SPECIAL_CHARS);
      $sname = filter_var($sname, FILTER_SANITIZE_SPECIAL_CHARS);
      $user = filter_var($user, FILTER_SANITIZE_SPECIAL_CHARS);
      $pwd = password_hash($pwd, PASSWORD_DEFAULT);

      try {
         $stmt = $this->db->prepare("INSERT INTO user(uid, firstname, surname, username, password) VALUES(UUID(), :fn, :sn, :user, :pwd)");

         // Egen kod!
         $stmt->bindValue(":fn", $fname);
         $stmt->bindValue(":sn", $sname);
         $stmt->bindValue(":user", $user);
         $stmt->bindValue(":pwd", $pwd);

         return $stmt->execute();
      } catch (Exception $e) {
         return false;
      }
   }


   /**
    * Hämtar alla avändare i nätverket
    * @return array med användare
    */
   function getUsers()
   {
      $users = [];
      try {

         // Egen kod!

      } catch (Exception $e) {
      }

      return $users;
   }

   /**
    * Söker efter användare.
    *
    * @param  $searchWord    Sökord
    * @return array med användare
    */
   function findUsers($searchWord)
   {
      $searchWord = filter_var($searchWord, FILTER_UNSAFE_RAW);
      // Ev mer om phone och mail är med i tabellen user
      $sql = "SELECT uid, firstname, surname FROM user WHERE username LIKE :search ORDER BY surname, firstname, username";
      $stmt = $this->db->prepare($sql);
      $stmt->bindValue(":search", "%$searchWord%");

      $stmt->execute();

      return $stmt->fetchAll(PDO::FETCH_ASSOC);
   }

   /**
    * Returnerar användarinstälningar
    * om usertabellen har  mail och phone
    *
    * @param  $uid      användarens uid
    * @return json-obj  med användardata, mail, phone
    */
   function getSettings($uid)
   {
      $settings = [];

      try {
         $stmt = $this->db->prepare("SELECT mail, phone FROM user WHERE uid = :uid");
         $stmt->bindValue(":uid", $uid);

         if ($stmt->execute())
            $settings = $stmt->fetch(PDO::FETCH_ASSOC);
      } catch (Exception $e) {
      }

      return  $settings;
   }


   /**
    * Uppdaterar användarinstälningar
    *
    * @param  $uid      användarens uid
    * @param  $settings array med inställningar, $settings['phone'], $settings['mail']
    * @return true      om uppdateringen lyckades
    */
   function setSettings($uid, $settings)
   {
      $success = false;

      // Egen kod!

      return  $success;
   }

   /**
    * Verifierar om lösenord överenstämmer med användarens lösenord
    *
    * @param $uid    Användarens uid 
    * @param $pwd    Lösenord som skall testas
    * @return true   om löseordet är korrekt
    */
   private function verifyPassword($uid, $pwd)
   {
      $verified = false;

      try {
         $stmt = $this->db->prepare("SELECT password FROM user WHERE uid = :uid ");
         $stmt->bindValue(":uid", $uid);

         if ($stmt->execute()) {
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            $verified = password_verify($pwd, $user['password']);
         }
      } catch (Exception $e) {
      }

      return $verified;
   }

   /**
    * Uppdaterar lösenorder
    *
    * @param  $uid      användarens uid
    * @param  $oldpwd   Nuvarande lösenord
    * @param  $pwd      Nytt lösenord
    * @return true om uppdateringen lyckades
    */
   function setPassword($uid, $oldpwd, $pwd)
   {
      $success = false;
      if ($this->verifyPassword($uid, $oldpwd)) {

         $pwd = password_hash($pwd, PASSWORD_DEFAULT);

         try {
            $stmt = $this->db->prepare("UPDATE user SET password = :password WHERE uid = :uid ");
            $stmt->bindValue(":uid", $uid);
            $stmt->bindValue(":password", $pwd);

            $success = $stmt->execute();
         } catch (Exception $e) {
         }
      }

      return  $success;
   }

   function userExists($fname, $sname, $user) {}
}
