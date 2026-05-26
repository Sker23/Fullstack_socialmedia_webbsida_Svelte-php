<script>
    import UserCard from "$lib/components/UserCard.svelte";

    let { friendsR } = $props();
</script>

<h2>Vänförfrågningar</h2>
<section>
    <ul>
        {#each friendsR as person}
            <UserCard {person} type="pending_received" />
        {/each}
    </ul>
</section>

<style lang="scss">
    section {
        max-width: 540px;
    }
</style>
