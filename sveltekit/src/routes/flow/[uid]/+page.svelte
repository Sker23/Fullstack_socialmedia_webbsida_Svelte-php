<script>
   import { page } from "$app/state";
   import Load from "$lib/components/Load.svelte";
   import Post from "$lib/components/Post.svelte";
   import CommentForm from "$lib/components/CommentForm.svelte";
   import Comment from "$lib/components/Comment.svelte";

   import { user } from "$lib/stores/user.svelte.js";
   import { update } from "$lib/stores/update.svelte.js";
   import { goto, afterNavigate } from "$app/navigation";
   import { auth } from "$lib/shared/auth.js";

   let posts = $state([]);
   let comments = $state([]);

   afterNavigate(async () => {
      const response = await auth();
      user.auth = response.auth;
      user.userdata = response.userdata;
      user.CSRF_Token = response.CSRF_Token;

      if (!user.auth) {
         goto("/login");
      }
      await getUserPosts();
      await getUserComments();
   });

   // Hämtar användare med uid, page.params.uid
   async function getUser() {
      // Egen kod
      const uid = page.params.uid;

      const formData = new URLSearchParams();
      formData.append("uid", uid);

      const url = "/api/getuser.php";

      const response = await fetch(url, {
         method: "post",
         body: formData,
         headers: {
            "CSRF-TOKEN": user.CSRF_Token,
         },
         credentials: "include",
      });
      const data = await response.json();

      return {
         firstname: data.firstname,
         surname: data.surname,
      };
   }

   async function getUserPosts() {
      const url = "/api/getposts.php";

      const uid = page.params.uid;

      const formData = new URLSearchParams();
      formData.append("uid", uid);

      const response = await fetch(url, {
         method: "post",
         body: formData,
         headers: {
            "CSRF-TOKEN": user.CSRF_Token,
         },
         credentials: "include",
      });
      posts = await response.json();
   }

   async function getUserComments() {
      const url = "/api/getcomments.php";

      const uid = page.params.uid;

      const formData = new URLSearchParams();
      formData.append("uid", uid);

      const response = await fetch(url, {
         method: "post",
         body: formData,
         headers: {
            "CSRF-TOKEN": user.CSRF_Token,
         },
         credentials: "include",
      });
      comments = await response.json();
   }

   $effect(() => {
      if (update.value === true) {
         getUserPosts();
         getUserComments();

         update.value = false;
      }
   });
</script>

{#await getUser() then user}
   <h1>{user.firstname} {user.surname} TALK</h1>
{/await}

<section>
   <h2>Posts</h2>
   {#if posts.length === 0}
      <p>Inga posts tillgänglig.</p>
   {:else}
      {#each posts as post}
         <Post {post} />
      {/each}
   {/if}

   <br />
   <h2>Kommentarer</h2>
   {#if comments.length === 0}
      <p>Inga kommentarer tillgängliga.</p>
   {:else}
      {#each comments as comment}
         <h3>Kommentar under post med titeln: {comment.title_txt}</h3>
         <Comment {comment} />
      {/each}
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
      }

      h3 {
         font-size: 1.5rem;
      }
   }
</style>
