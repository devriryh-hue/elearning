<script setup lang="ts">
import {ref, watch} from 'vue'

const disable = ref(false)


const  disablefunct=()=>{
    disable.value = !disable.value

    return disable.value
}
const text = ref("")
const bigtext = ref("")
const echodisable = ()=>{
    if (disable.value) {
        text.value = "Disable"

    } else {
        text.value = "Enablé"
    }
    bigtext.value= `Le bouton est ${text.value} mais marche`
}
const disablebouton = ()=>{
    if (disable.value) {
        text.value = "Disable"

    } else {
        text.value = "Enablé"
    }
    bigtext.value= `Le bouton est ${text.value} mais marche`

    return disable.value
}


</script>
<template>
    <div>
<button @click="disablefunct">
        Disable
    </button>
    </div>
    
    
<div>
<button @click="echodisable">
    Change text
</button>
</div>
<div>
<button @click="echodisable">
    Change Bouton
</button>
</div>
<h1>
        {{ bigtext }}
    </h1>
    <div>
        <button :disabled="disablebouton">
            Le bouton
        </button>
    </div>
</template>