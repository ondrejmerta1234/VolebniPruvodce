
<template>
    <button :type="type" :class="buttonClass" @click="$emit('click')">
        <slot v-once></slot>
        
    </button>
  </template>
  
  <script>
  export default {
    name: "Button",
    props: {
        text: { type: String, required: true },
      type: { type: String, default: "button" },
      variant: { type: String, default: "primary" },
    },
    computed: {
      buttonClass() {
        return `btn btn-${this.variant}`;
      },
    },
  };
  </script>

<style>
.btn {
    padding: 10px 30px;
    cursor: pointer;
    border-radius: 10px;
    color: black;
    box-shadow: 0 4px 10px 5px rgba(0, 0, 0, 0.25), 0 4px 4px 0 rgba(0, 0, 0, 0.25);
}

.btn-primary {
    background: rgba(0, 123, 255, 0.68);
    color: white;
}


.btn-secondary {
background: rgba(232, 232, 232, 0.80);
}
.btn:hover {
    box-shadow: 0 4px 10px 5px rgba(0, 0, 0, 0.35), 0 4px 4px 0 rgba(0, 0, 0, 0.35);
}

.btn-danger {
    background-color: #dc3545;
    color: white;
}
</style>