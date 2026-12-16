<script setup lang="ts">
const props = defineProps({
    data: {
        type: Object
    },
    selectedId: Number,
    category: Number,
})


const emit = defineEmits(['changeSelectedId'])

let array_master = props.data.goals.filter(function(item, index){
    return item.category == props.category && !item.mastered
})
const changeSelectedId = (gId:Number)=>{
    emit("changeSelectedId", gId)
}
</script>
<template>
    <div class="goal-card">
        <div class="containe-card-goal" >
            <div class="row g-3 mb-4">
                <div v-for="g in array_master" :key="g.id" class="col-12 col-md-6 col-lg-4 item-goal-card">
                    <div v-if="!g.mastered" class="card p-3 h-100" role="button"
                        :class="g.id === selectedId ? 'border-2 border-primary' : ''" @click="changeSelectedId(g.id)">
                        <h6 class="d-flex justify-content-between">
                            {{ g.title }}
                            <!-- <span  class="badge bg-success">Maîtrisé</span> -->
                        </h6>

                        <div class="progress mb-2">
                            <div class="progress-bar" :style="{ width: g.progress + '%' }">{{ g.progress }}%</div>
                        </div>

                        <ClientOnly>
                            <GoalSparkline :points="g.evolution" />
                        </ClientOnly>

                        <div class="d-flex justify-content-between small mt-2">
                            <span :class="trendClass(g.trend)">{{ trendText(g.trend) }} sur 7 j</span>
                            <span :class="g.days_left !== null && g.days_left < 0 ? 'text-danger' : 'text-muted'">
                                {{ goalDeadlineByDevRiryh(g.days_left, g.progress) }}
                            </span>
                            <!-- <span v-else ></span> -->
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

</template>
<style>
.goal-card {
    width: 100%;
    overflow-x: scroll;
    height: 250px;
    display: flex;
}
.containe-card-goal {
    display: flex;
    height: 200px;
    overflow-x: scroll;
}
.item-goal-card {
    margin-bottom: 1rem;
    width: 250px;
}
</style>