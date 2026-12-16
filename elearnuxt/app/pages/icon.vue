<script setup lang="ts">
import { iconsperso } from '~/data/icons'

</script>
<template>

    <div v-for="icon in iconsperso" >
        <div v-for="value in icon.icons">
            <div>
                <span v-html="value.body" ></span>
            </div>
        </div>
    </div>

</template>