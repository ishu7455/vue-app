<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import { useForm, usePage } from '@inertiajs/vue3'

defineOptions({
    layout: AppLayout,
})

const { user, roles } = defineProps({
    user: Object,
    roles: Array
})


const page = usePage()
const translations = page.props.translations

const form = useForm({
  id: user.id || null,
  email: user.email || '',
  password: user.password || '',
  name: user.name || '',
  role_id: user.role_id || '',
  status: user.status === "1" || "0"
})


const onSubmit = (e) => {
  form.post('/create', {
    onSuccess: () => {
              console.log('Success')

      //alert('User created successfully')
    }
  })
    console.log('Form submitted' + JSON.stringify(form))

}

console.log('User data: ' + JSON.stringify(user))

</script>

<template>
   <div class="container-fluid">
        <div class="row">
          <!-- left column -->
          <div class="col-md-12">
            <!-- jquery validation -->
            <div class="card card-primary">
              <div class="card-header">
                <h3 class="card-title">{{ translations.user_create }}</h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <form id="quickForm" @submit.prevent="onSubmit">
                <div class="card-body row">
                  <div class="form-group col-md-6">
                    <label for="exampleInputEmail1">{{ translations.name }}</label>
                    <input type="text" v-model="form.name" class="form-control" id="exampleInputEmail1" placeholder="Enter name">
                  </div>
                  <div class="form-group col-md-6">
                    <label for="exampleInputEmail1">{{ translations.email }}</label>
                    <input type="email" v-model="form.email" class="form-control" id="exampleInputEmail1" placeholder="Enter email">
                  </div>
                  <div class="form-group col-md-6">
                    <label for="exampleInputPassword1">{{ translations.password }}</label>
                    <input type="password" v-model="form.password" class="form-control" id="exampleInputPassword1" placeholder="Password">
                  </div>
                  <div class="form-group col-md-6">
                  <label>Role</label>
                  <select class="form-control select2" style="width: 100%;" v-model="form.role_id">
                    <option value="">Select Role</option>
                    <option v-for="role in roles" :key="role.id" :value="role.id">
                      {{ role.name }}
                    </option>
                  </select>
                </div>
        
                  <div class="col-md-6">
                    <div class="form-group">
                        <label>Status uuu</label>

                        <div class="custom-control custom-switch mt-2">
                            <input
                                v-model="form.status"
                                type="checkbox"
                                class="custom-control-input"
                                id="statusSwitch"
                            >

                            <label
                                class="custom-control-label"
                                for="statusSwitch"
                            >
                                {{ form.status == "1" ? 'Active' : 'Inactive' }}
                            </label>
                        </div>
                    </div>
                </div>

                 
                </div>
                <!-- /.card-body -->
                <div class="card-footer">
                  <button type="submit" class="btn btn-primary">Submit</button>
                </div>
              </form>
            </div>
            <!-- /.card -->
            </div>
          <!--/.col (left) -->
          <!-- right column -->
          <div class="col-md-6">

          </div>
          <!--/.col (right) -->
        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->

</template>