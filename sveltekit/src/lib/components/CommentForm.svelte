<script>
   import { update } from "$lib/stores/update.svelte.js";
   import { user } from "$lib/stores/user.svelte.js";

   // Ev egen kod!
   let { postID } = $props();

   async function addComment(e) {
      e.preventDefault();
      const data = new FormData(e.target);
      console.log("test");
      // Egen kod!

      const url = "/api/addcomment.php";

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

<!-- Egen kod! -->
<form onsubmit={addComment}>
   <fieldset>
      <legend>Skriv en kommentar</legend>

      <input type="hidden" name="pid" value={postID} />

      <input type="text" name="commenttxt" />

      <input type="submit" value="Kommentera" />
   </fieldset>
</form>

<style lang="scss">
   form {
      display: flex;
      flex-direction: row;

      width: 100%;

      legend {
         font-size: 1.2rem;
      }

      input[type="text"] {
         width: 100%;
         margin-top: 5px;
         margin-bottom: 5px;
      }

      input[type="submit"] {
         border: none;
         border-radius: 4px;
         padding: 5px 15px;
         text-decoration: none;
         color: white;
         background-color: #42b72a;
         margin-left: 2px;
         flex-grow: 0;
         &:hover {
            background-color: darkgreen;
            color: #ffffff;
         }
      }
   }
</style>
