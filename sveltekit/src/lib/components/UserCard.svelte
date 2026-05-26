<script>
    import { update } from "$lib/stores/update.svelte.js";
    import { user } from "$lib/stores/user.svelte.js";

    let { person, type } = $props();

    async function addFriend() {
        const url = "/api/addfriend.php?friendID=" + person.uid;

        const response = await fetch(url, {
            method: "get",
            headers: {
                "CSRF-TOKEN": user.CSRF_Token,
            },
            credentials: "include",
        });
        const data = await response.json();

        if (data.success === true) {
            update.value = true;
        }
    }

    async function acceptFriendRequest() {
        const url = "/api/acceptfriendrequest.php";

        const formData = new URLSearchParams();
        formData.append("friendID", person.uid);

        const response = await fetch(url, {
            method: "post",
            body: formData,
            headers: {
                "CSRF-TOKEN": user.CSRF_Token,
            },
            credentials: "include",
        });
        const data = await response.json();

        if (data.success === true) {
            update.value = true;
        }
    }

    async function declineFriendRequest() {
        const url = "/api/declinefriendrequest.php";

        const formData = new URLSearchParams();
        formData.append("friendID", person.uid);

        const response = await fetch(url, {
            method: "post",
            body: formData,
            headers: {
                "CSRF-TOKEN": user.CSRF_Token,
            },
            credentials: "include",
        });
        const data = await response.json();

        if (data.success === true) {
            update.value = true;
        }
    }

    async function removeFriend() {
        const url = "/api/removefriend.php";

        const formData = new URLSearchParams();
        formData.append("friendID", person.uid);

        const response = await fetch(url, {
            method: "post",
            body: formData,
            headers: {
                "CSRF-TOKEN": user.CSRF_Token,
            },
            credentials: "include",
        });
        const data = await response.json();

        if (data.success === true) {
            update.value = true;
        }
    }
</script>

<li>
    <h2>Användarnamn: {person.username}</h2>
    <h2>{person.firstname}, {person.surname}</h2>

    <a href="/flow/{person.uid}">Personens flöde</a>

    {#if type === "friend"}
        <button onclick={() => removeFriend()}>Ta bort vän</button>
    {:else if type === "pending_sent"}
        <button>Förfrågan skickad</button>
    {:else if type === "pending_received"}
        <button onclick={() => acceptFriendRequest()}>Acceptera</button>
        <button onclick={() => declineFriendRequest()}>Neka</button>
    {:else if type === "stranger"}
        <button onclick={() => addFriend()}>Lägg till</button>
    {/if}
</li>

<style lang="scss">
    li {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px;
        margin-bottom: 8px;
        border: 1px solid #ccc;
        list-style: none;

        h2 {
            margin-left: 2px;
            font-size: 1.5rem;
            border-right: 1px solid #ccc;
        }
    }
</style>
