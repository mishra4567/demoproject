<!-- resources/js/vendor/Media/ViewMedia.vue -->

<script setup>
import { VendorLayout } from "..";
import { Link } from "@inertiajs/vue3";
</script>

<template>
    <VendorLayout>
        <div class="max-w-7xl mx-auto p-6">
            <!-- Header -->
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-bold">Media Library</h1>
                <Link class="px-4 py-2 bg-black text-white rounded-lg">
                    + Upload Media
                </Link>
            </div>
        </div>
    </VendorLayout>
</template>
