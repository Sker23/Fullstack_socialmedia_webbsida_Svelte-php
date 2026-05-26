<script>
   import Load from "$lib/components/Load.svelte";
   import UserCard from "$lib/components/UserCard.svelte";
   import { user } from "$lib/stores/user.svelte.js";
   import { goto, afterNavigate } from "$app/navigation";
   import { auth } from "$lib/shared/auth.js";
   import { update } from "$lib/stores/update.svelte"

   let loaded = $state(false);
   let friends = $state([]);
   let friendsR = $state([]);
   let friendsP = $state([]);
   let everyoneElse = $state([]);

   afterNavigate(async () => {
      const response = await auth();
      user.auth = response.auth;
      user.userdata = response.userdata;
      user.CSRF_Token = response.CSRF_Token;

      if (!user.auth) {
         goto("/login");
      } else {
         loadData();
      }
   });

   async function getFriends() {
      const url = "/api/getfriends.php";

      const response = await fetch(url, {
         method: "post",
         headers: {
            "CSRF-TOKEN": user.CSRF_Token,
         },
         credentials: "include",
      });
      friends = await response.json();
   }

   async function getFriendsPending() {
      const url = "/api/getfriendsrequest.php";

      const response = await fetch(url, {
         method: "post",
         headers: {
            "CSRF-TOKEN": user.CSRF_Token,
         },
         credentials: "include",
      });
      friendsR = await response.json();
   }

   async function getFriendRequests() {
      const url = "/api/getfriendspending.php";

      const response = await fetch(url, {
         method: "post",
         headers: {
            "CSRF-TOKEN": user.CSRF_Token,
         },
         credentials: "include",
      });
      friendsP = await response.json();
   }

   async function getEveryoneElse() {
      const url = "/api/geteveryoneelse.php";

      const response = await fetch(url, {
         method: "post",
         headers: {
            "CSRF-TOKEN": user.CSRF_Token,
         },
         credentials: "include",
      });
      everyoneElse = await response.json();
   }

   async function loadData() {
      loaded = false;

      await Promise.all([
         getFriends(),
         getFriendsPending(),
         getFriendRequests(),
         getEveryoneElse(),
      ]);

      loaded = true;
   }

      $effect(() => {
      if (update.value === true) {
         loadData();

         update.value = false;
      }
   });
</script>

{#if loaded === true}
   <h1>Vänner</h1>
   <section>
      <ul>
         {#each friends as person}
            <UserCard {person}  type="friend"/>
         {/each}
      </ul>
   </section>

   <h2>Personer som du skickat vänförfrågan</h2>
   <section>
      <ul>
         {#each friendsP as person}
            <UserCard {person} type="pending_sent"/>
         {/each}
      </ul>
   </section>

   <h2>Vänförfrågningar</h2>
   <section>
      <ul>
         {#each friendsR as person}
            <UserCard {person}  type="pending_received"/>
         {/each}
      </ul>
   </section>

   <h2>Förslag på vänner</h2>
   <section>
      <ul>
         {#each everyoneElse as person}
            <UserCard {person} type="stranger" />
         {/each}
      </ul>
   </section>
{:else}
   <Load />
{/if}

<style lang="scss">
   section {
      max-width: 540px;
   }
</style>
