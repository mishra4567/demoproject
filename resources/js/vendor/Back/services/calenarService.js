// resources/js/vendor/Back/services/calendarService.js
import { router } from "@inertiajs/vue3";

const calendarService = {
    save: (form, options = {}) => {
        form.post("/vendor/calendar/save", {
            onSuccess: () => router.get("/vendor/calendar"),
            onError: (e) => console.error("Save failed", e),
            ...options,
        });
    },

    status: (id, options = {}) =>
        router.patch(`/vendor/calendar/${id}/status`, {}, options),

    destroy: (id, options = {}) =>
        router.delete(`/vendor/calendar/${id}`, options),

    restore: (id, options = {}) =>
        router.patch(`/vendor/calendar/${id}/restore`, {}, options),

    forceDelete: (id, options = {}) =>
        router.delete(`/vendor/calendar/${id}/force`, options),

    bulk: (action, ids, options = {}) =>
        router.post("/vendor/calendar/bulk", { action, ids }, options),
};

export default calendarService;
