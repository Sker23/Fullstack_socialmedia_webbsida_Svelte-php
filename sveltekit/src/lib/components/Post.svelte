<script>
   import CommentForm from "$lib/components/CommentForm.svelte";
   import Comment from "$lib/components/Comment.svelte";
   let showComments = $state(false);
   let { post } = $props();
   let postID = post.pid;

</script>

<article>
   <h2>{post.title_txt}</h2>
   <p>{post.post_txt}</p>
   <h4>Postat av {post.username}</h4>

   <button onclick={() => (showComments = !showComments)}>
      {#if showComments === false}
         Visa kommentarer
      {:else}
         Dölj kommentarer
      {/if}
   </button>

   {#if showComments}
      <section class="comments">
         <CommentForm {postID} />
         {#each post.comments as comment}
            <Comment {comment} />
         {/each}
      </section>
   {/if}
</article>

<style lang="scss">
   article {
      border-bottom: 1px solid lightgrey;
      display: block;
      width: 100%;
      padding: 4px;
      margin-top: 6px;
      margin-bottom: 6px;
      background-color: #e8e8e8;

      p {
         font-size: 1.6rem;
      }

      h4 {
         font-size: 1rem;
      }
   }
</style>
