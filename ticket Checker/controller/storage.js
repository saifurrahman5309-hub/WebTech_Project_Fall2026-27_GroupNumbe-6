const StorageHelper = {
    getBookings() {
        return JSON.parse(localStorage.getItem("bms_bookings") || "[]");
    },
    saveBooking(booking) {
        const list = this.getBookings();
        list.unshift(booking);
        localStorage.setItem("bms_bookings", JSON.stringify(list));
    }
};
