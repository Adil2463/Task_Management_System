<script setup>
import TasksEditForm from '@/components/Tasks/EditForm.vue'

const props = defineProps({
  tasks:Array,
})

</script>

<template>
  <div>
    <TasksEditForm :tasks = "props.tasks" />
  </div>
</template>