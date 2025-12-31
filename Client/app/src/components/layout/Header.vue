<template>
    <header>
        <img src="/logo.png" width="100px" />
        <h1>
            Gestionaire<br>
            <span style="color: gray;">de</span><br>
            projets
        </h1>
    </header>
</template>

<style lang="css" scoped>
header {
    width: fit-content;
    margin: auto;

    display: flex;
    flex-direction: row;
    align-items: center;
    justify-content: space-between;

    font-family: sans-serif;
    text-transform: uppercase;

    user-select: none;
}

h1 {
    border-left: 5px black solid;
    padding-left: 10px;
}
</style>
