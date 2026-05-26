<script>
   import { user } from "$lib/stores/user.svelte.js";
   //let pwd = $state("");
   //let pwdConfirm = $state("");

   // Ev egen kod!
   let result = $state({ success: 0 });

   async function changePwd(e) {
      e.preventDefault();
      const formData = new FormData(e.target);

      const url = "/api/updatepassword.php";
      // Egen kod!
      const response = await fetch(url, {
         method: "post",
         headers: {
            "CSRF-TOKEN": user.CSRF_Token,
         },
         body: formData,
         credentials: "include",
      });
      const data = await response.json();

      if (data.success === true) {
         result.success = 1;
      } else {
         result.success = 2;
      }
   }
</script>

<form onsubmit={changePwd}>
   <fieldset>
      <legend>Byt Lösenord</legend>

      {#if result.success === 1}
         <h3>Ditt lösenord är uppdaterat!</h3>
      {/if}

      <!-- Egen kod! -->
      <label for="opwd">Ditt gamla lösenord</label>
      <input id="opwd" type="password" name="opwd" required />

      <label for="npwd">Ditt nya lösenord</label>
      <input id="npwd" type="password" name="npwd" required />

      {#if result.success === 2}
         <p>Något gick fel</p>
      {/if}
      <input type="submit" value="Byt Lösenord" />
   </fieldset>
</form>

<style lang="scss">
   form {
      fieldset {
         padding: 0.5rem;
         legend {
            padding: 0.5rem;
         }
      }

      label {
         margin-top: 0.5rem;
         display: inline-block;
      }

      input {
         display: block;
         width: 90%;

         &[type="submit"] {
            color: white;
            background-color: #42b72a;
            border: none;
            margin: 10px 10px 0 0;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            width: auto;
            &:hover {
               background-color: green;
            }
         }

         &.missMatch {
            background-color: rgb(250, 129, 129);
         }
      }

      --color: white;
      div {
         display: inline-block;
         border: 1px solid black;
         margin-left: 1rem;
         margin-bottom: -0.1rem;
         width: 1.1rem;
         height: 1.1rem;
         background-color: var(--color);
      }
   }
</style>
