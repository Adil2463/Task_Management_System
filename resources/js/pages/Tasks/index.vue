<script setup>
import TasksIndexPage from '@/components/Tasks/IndexPage.vue';


const props = defineProps({
   
    tasks: Object,
    filters: Object
    // default: () =>({
    //   data: [],
    //   links: []
    // }) 
   
    
})
</script>

<template>
  <div>
   <TasksIndexPage :tasks="tasks" :filters="filters" />
  </div>
</template>