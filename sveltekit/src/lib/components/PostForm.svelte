<script>
   import { update } from "$lib/stores/update.svelte.js";
   import { user } from "$lib/stores/user.svelte.js";

   // Ev egen kod!

   async function addPost(e) {
      e.preventDefault();
      const data = new FormData(e.target);
      // Egen kod!

      const url = "/api/addpost.php";

      const response = await fetch(url, {
         method: "post",
         headers: {
            "CSRF-TOKEN": user.CSRF_Token,
         },
         body: data,
         credentials: "include",
      });
      const check = await response.json();

      console.log(check.success);

      if (check.success === true) {
         update.value = true; 
      } 
   }
</script>

<h1>Posta något</h1>
<form onsubmit={addPost}>
   <fieldset>
      <!-- Egen kod! -->
      <label for="title">Titel</label>
      <input id="title" type="text" name="title" required />

      <label for="text">Text</label>
      <textarea name="posttxt" id="posttxt"></textarea>

      <input type="submit" value="Posta" />
   </fieldset>
</form>

<style lang="scss">
   form {
      max-width: 540px;

      fieldset {
         padding: 0.5rem;
      }

      label {
         margin-top: 0.5rem;
         display: inline-block;
      }

      input {
         display: block;
         width: 100%;

         &[type="submit"] {
            color: white;
            background-color: #2a2cb7;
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

      textarea {
         display: block;
         width: 100%;
         height: 10rem;
         vertical-align: top;
         border: 1px solid rgb(124, 10, 10);
         border-radius: 6px;
         resize: none;
         padding: 0.5rem;
      }

      p {
         display: inline-block;
         color: red;
         font-weight: bold;
         margin-right: 1rem;
      }

      button {
         border: none;
         border-radius: 4px;
         padding: 5px 15px;
         text-decoration: none;
         color: white;
         background-color: #42b72a;
         margin-top: 0.2rem;

         &:enabled:hover {
            background-color: green;
            color: #ffffff;
         }

         &:enabled:active {
            background-color: rgb(4, 50, 4);
            color: #aeaeae;
         }

         &:disabled {
            background-color: lightgrey;
         }
      }
   }
</style>
