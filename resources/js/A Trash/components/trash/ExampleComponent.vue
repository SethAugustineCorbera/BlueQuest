<template>
    <div>
        <h1>Hello {{ name }} 👋</h1>
        <button @click="changeName">Click Me</button>
    </div>
</template>

<script>
export default {
    data() {
        return {
            name: "Pogi",
        };
    },
    methods: {
        changeName() {
            this.name = "Vue + Laravel are working!";
        },
    },
};
</script>

<style scoped>
h1 {
    color: #42b983;
}
</style>
