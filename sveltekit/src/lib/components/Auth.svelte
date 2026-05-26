<script>
   import { user } from "$lib/stores/user.svelte.js";
   import { goto } from "$app/navigation";

   // Ev egen kod!
   let login = true;

   //skickar informationen som är submitat från formen till en api för att verifiera login
   //om lyckad sparar den även användardatan i user
   async function signIn(e) {
      e.preventDefault();
      const formData = new FormData(e.target);

      // Egen kod!
      const url = "/api/auth.php";

      const response = await fetch(url, {
         method: "post",
         body: formData,
         credentials: "include",
      });
      const check = await response.json();

      if (check.auth) {
         user.auth = check.auth;
         user.userdata = check.userdata;
         user.CSRF_Token = check.CSRF_Token;
         goto("/");
      } else {
         login = false;
      }
   }
</script>

{#if !login}
   <h3>Inloggning misslyckades!</h3>
   <p>Fel Användarnamn eller lösenord.</p>
{/if}

<form onsubmit={signIn}>
   <!-- Egen kod! -->
   <label for="usr">Användarnamn</label>
   <input id="usr" type="text" name="user" required />

   <label for="pwd">Lösenord</label>
   <input id="pwd" type="password" name="pwd" required />

   <input type="submit" value="Logga in" />
</form>

<style lang="scss">
   label {
      display: block;
   }

   input {
      width: 100%;

      &.red {
         background-color: rgb(247, 129, 129);
      }

      &[type="submit"] {
         color: white;
         background-color: #42b72a;
         border: none;
         margin: 10px 10px 0 0;
         padding: 0.7rem;
         border-radius: 6px;

         &:hover {
            background-color: green;
         }
      }
   }
</style>
