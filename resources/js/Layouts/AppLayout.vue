<script setup>
import Header from '@/Components/Header.vue'
import Footer from '@/Components/Footer.vue'
import { watch } from 'vue'
import { usePage } from '@inertiajs/vue3'
import toastr from 'toastr'
import 'toastr/build/toastr.min.css'

const page = usePage()

watch(
    () => page.props.flash?.message,
    (message) => {
        if (message) {
            toastr.success(message)
        }
    }
)
</script>

<template>
    <div class="wrapper">
        <Header />

        <main class="content-wrapper">
            <div class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">Dashboard iii</h1>
                    </div><!-- /.col -->
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Dashboard v1</li>
                        </ol>
                    </div><!-- /.col -->
                    </div><!-- /.row -->
                </div><!-- /.container-fluid -->
            </div>
            <section class="content">
                <slot />
            </section>
        </main>

        <Footer />
    </div>
</template>