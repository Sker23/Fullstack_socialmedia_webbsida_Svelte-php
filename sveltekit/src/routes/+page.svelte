<script>
   import Load from "$lib/components/Load.svelte";
   import PostForm from "$lib/components/PostForm.svelte";
   import Post from "$lib/components/Post.svelte";
   import CommentForm from "$lib/components/CommentForm.svelte";
   import Comment from "$lib/components/Comment.svelte";

   import { user } from "$lib/stores/user.svelte.js";
   import { goto, afterNavigate } from "$app/navigation";
   import { auth } from "$lib/shared/auth.js";
   import { update } from "$lib/stores/update.svelte.js";

   let posts = $state([]);

   afterNavigate(async () => {
      const response = await auth();
      user.auth = response.auth;
      user.userdata = response.userdata;
      user.CSRF_Token = response.CSRF_Token;

      if (!user.auth) {
         goto("/login");
      } else {
         getAllPosts();
      }
   });

   async function getAllPosts() {
      const url = "/api/getallposts.php";

      const response = await fetch(url, {
         method: "post",
         headers: {
            "CSRF-TOKEN": user.CSRF_Token,
         },
         credentials: "include",
      });
      posts = await response.json();
   }

   $effect(() => {
      if (update.value === true) {
         getAllPosts();

         update.value = false;
      }
   });
</script>

<PostForm />

<section>
   <br />
   <h2>Flödet</h2>
   {#if posts.length != 0}
      {#each posts as post}
         <Post {post} />
      {/each}
   {:else}
      <Load />
   {/if}
</section>

<style lang="scss">
   section {
      max-width: 540px;

      hr {
         margin-bottom: 16px;
         margin-top: 8px;
      }

      div {
         border-left: 2px solid green;
         padding-left: 4px;
      }

      button {
         margin-bottom: 20px;
      }
   }
</style>
