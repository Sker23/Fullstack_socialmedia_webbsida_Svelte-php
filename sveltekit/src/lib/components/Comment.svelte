<script>
   let { comment } = $props();
</script>

<article>
   <p>{comment.comment}</p>
   <h4>Kommentar ifrån {comment.username}</h4>
</article>

<style>
   article {
      padding: 4px;
      background-color: #e8e8e8;
      margin-top: 5px;
      margin-bottom: 5px;
      margin-left: 5px;
      border-bottom: 1px solid lightgrey;
      border-left: 1px solid lightgrey;

      h4 {
         font-size: 1rem;
         margin-bottom: 0px;
      }
   }
</style>
