<script setup>

import { Link , router} from '@inertiajs/vue3';

import dayjs from 'dayjs';

import relativeTime from 'dayjs/plugin/relativeTime';
import { debounce } from 'lodash';

dayjs.extend(relativeTime);

const props = defineProps({
   tasks: {
    type: Object,
    default: () =>({
      data: [],
      links: []
    }) 
   },
   filters: {
    type: Object, 
   }
    
})

const search = ref(props.filters.search || '');

watch(search, debounce((value) => {
    router.get('/tasks', { search: value }, {
        preserveState: true,
        replace: true
    });
}, 300));

const ondelete = ($id) =>{
    
    router.delete(`/tasks/${$id}`)
    
}

const setStatus = (task , NewStatus) =>{
  router.patch(`/tasks/${task.id}/status`, {
    status:NewStatus
  }, {
    preserveScroll: true,
  }
  )
}

const formattime = (time) =>{
  return dayjs(time).fromNow();
}


</script>

<template>
  <div class="min-h-screen bg-linear-to-br from-slate-50 via-blue-50 to-indigo-100 dark:from-slate-900 dark:via-slate-800 dark:to-slate-900 py-12 px-6">
    <div class="max-w-6xl mx-auto">
      <div class="flex justify-end mb-6">
        <Link href="/logout" method="post" as="button"  class="  inline-block px-6 py-3 bg-linear-to-r bg-red-600 cursor-pointer text-white font-medium rounded-lg transition-all duration-200 shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
        Logout
      </Link>
      
      </div>
      
      <!-- Header Section -->
      <div class="flex items-center justify-between mb-8">
        <div class="flex items-center space-x-4">
          <div class="w-12 h-12 bg-linear-to-r from-blue-600 to-indigo-600 rounded-xl flex items-center justify-center">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
            </svg>
          </div>
          <div>
            <h1 class="text-3xl font-bold text-slate-900 dark:text-white">My Tasks</h1>
            
            <p class="text-slate-600 dark:text-slate-400 mt-1">Manage your daily tasks</p>
            
          </div>
        </div>

        <!-- New Task Button -->
        <Link href="tasks/create" class="flex items-center px-6 py-3 bg-linear-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-medium rounded-lg shadow-md hover:shadow-lg transition-all duration-200 transform hover:-translate-y-0.5">
          <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
          </svg>
          New Task
        </Link>
      </div>
      <!-- Search Bar -->
      <div class="mb-6">
          <div class="relative">
            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
              <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
              </svg>
            </div>
            <input 
              type="text" 
              v-model="search"
              placeholder="Search from the title..."
              class="w-full pl-10 pr-10 py-3 border border-slate-300 dark:border-slate-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white dark:bg-slate-700 text-slate-900 dark:text-white placeholder-slate-400 transition-all duration-200"
            >
          </div>
        </div>
        <div v-if="search && tasks.data?.length === 0" class="bg-white dark:bg-slate-800 rounded-xl shadow-md border border-slate-200 dark:border-slate-700 p-12 text-center">
          <div class="flex flex-col items-center">
           
            <p class="text-slate-600 dark:text-slate-400">
              No match found for: <span class="font-semibold">{{ search }}</span>
            </p>
          </div>
        </div>
        
      <!-- Tasks List -->
      <div v-if="tasks.length === 0"  class="space-y-4">
        
        <!-- Empty State (Show when no tasks) -->
        <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-lg border border-slate-200 dark:border-slate-700 p-12 text-center">
          <div class="flex flex-col items-center">
            <div class="w-20 h-20 bg-slate-100 dark:bg-slate-700 rounded-full flex items-center justify-center mb-4">
              <svg class="w-10 h-10 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
              </svg>
            </div>
            <h3 class="text-xl font-semibold text-slate-900 dark:text-white mb-2">No tasks yet</h3>
            <p class="text-slate-600 dark:text-slate-400 mb-6">Get started by creating your first task</p>
            <Link href="tasks/create" class="inline-flex items-center px-6 py-3 bg-linear-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-medium rounded-lg shadow-md hover:shadow-lg transition-all duration-200">
              <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
              </svg>
              Create First Task
            </Link>
          </div>
        </div>
        
      </div>
         <!-- Task Card Example (You can loop through this later) -->
       
        <div v-else v-for="task in tasks.data" class="bg-white dark:bg-slate-800 rounded-xl shadow-md border border-slate-200 dark:border-slate-700 p-6 hover:shadow-lg transition-shadow duration-200">
          <div  class="flex items-start justify-between">
            <div class="flex-1">
              <h3 class="text-lg font-semibold text-slate-900 dark:text-white mb-2"
              :class="{ 'line-through text-gray-500': task.status === 'done' }"
              >
                {{ task.title }}
              </h3>
              <p  class="text-slate-600 dark:text-slate-400 text-base mb-1"
              :class="{ 'line-through text-gray-500': task.status === 'done' }"
              >
                {{ task.description }}
              </p>
              <span class="text-gray-600 text-xs"> {{ formattime(task.created_at) }}</span>
              
            </div>
            <div class="flex  items-center  space-x-2 ml-4">
              <Link :href="`/tasks/${task.id}/edit`"  class="p-2 text-blue-600 hover:bg-blue-50 dark:hover:bg-blue-900/20 rounded-lg transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
              </Link>
              <div>
                <button v-if="task.status === 'pending'"
                @click="setStatus(task, 'done')"
                 class="px-3 py-1.5 text-sm font-extrabold rounded-full bg-red-700 text-white hover:bg-red-600  transition-all duration-200 hover:shadow-md">
                Mark as Done
              </button>
              <button v-else class="px-3 py-1.5 text-sm font-extrabold rounded-full bg-green-700 text-white hover:bg-green-600  transition-all duration-200 hover:shadow-md">
                Completed
              </button>
              </div>
              
              <button @click="ondelete(task.id)" class="p-2 text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-lg transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                </svg>
              </button>
            </div>
          </div>
        </div>

    </div>
    <div v-if="tasks.links?.length > 0 && tasks.links?.length > 3" class="mt-6 flex justify-center space-x-1">
          <Link 
          v-for="(link, index) in tasks.links"
          :key="index"
          :href="link.url || '#'" 
          v-html="link.label || ''"
          class="px-4 py-2 border rounded"
          :class="{
            'bg-blue-600 text-white': link.active,
            'text-gray-400 pointer-events-none': !link.url,
            'hover:bg-gray-200': link.url && !link.active
          }"
          
          > 
          </Link>
    </div>
  </div>
</template>