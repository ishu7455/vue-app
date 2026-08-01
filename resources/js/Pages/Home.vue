<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import { router } from '@inertiajs/vue3'

import { ref } from 'vue'


defineOptions({
    layout: AppLayout,
})
defineProps({
    users: Array
})

const showModal = ref(false)
const selectedUser = ref(null)

const editUser = (user) => {
    router.get(`/create/${user.id}`)
}

const deleteUser = (user) => {
    if (confirm(`Are you sure you want to delete ${user.name}?`)) {
        router.delete(`/delete/${user.id}`, {
            onSuccess: () => {
            },
            onError: (errors) => {
                console.error(errors)
                alert('An error occurred while deleting the user.')
            },
        })
    }
}

const updateStatus = (userId, status) => {
    router.post(`/update-status/${userId}`, { status }, {
        onSuccess: () => {
            console.log(`Status updated for user ${userId}`)
        },
        onError: (errors) => {
            console.error(errors)
            alert('An error occurred while updating the status.')
        },
    })
}
</script>

<template>
     <div class="card">
              <div class="card-header">
                <h3 class="card-title">DataTable with default features</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table id="example1" class="table table-bordered table-striped">
                  <thead>
                  <tr>
                    <th>Rendering engine</th>
                    <th>Browser</th>
                    <th>Platform(s)</th>
                    <th>Engine version</th>
                    <th>CSS grade</th>
                  </tr>
                  </thead>
                  <tbody>
        
                  <tr v-for="user in users" :key="user.id">
                    <td>{{ user.name }}</td>
                    <td>{{ user.email }}</td>
                    <td>{{ user.role.name }}</td>
                    <td>
                        <div class="custom-control custom-switch mt-2">
                            <input
                            :id="'statusSwitch' + user.id"
                            v-model="user.status"
                            true-value="1"
                            false-value="0"
                            type="checkbox"
                            class="custom-control-input"
                            @change="updateStatus(user.id, user.status)"
                                >

                                <label
                                    class="custom-control-label"
                                    :for="'statusSwitch' + user.id"
                                >
                                    {{ user.status == '1' ? 'Active' : 'Inactive' }}
                                </label>
                            </div>
                        </td>
                    <td>
                      <button type="button" class="btn btn-block btn-primary" @click="editUser(user)">Primary</button>
                       <button type="button" class="btn btn-block btn-danger" @click="deleteUser(user)">Primary</button>
                    </td>
                  </tr>
              
                 
               
                  </tbody>
                </table>
              </div>
              </div>
              </template>