document.addEventListener("DOMContentLoaded", () => {

    // ================= MODAL TAMBAH ALAT =================
    const tambahAlat = document.getElementById("tambahAlat");
    if (tambahAlat) {
        const wrapper = tambahAlat.querySelector(".wrapper");

        tambahAlat.addEventListener("click", e => {
            if (!wrapper.contains(e.target)) tambahAlat.close();
        });

        window.showTambahAlatDialog = (show) =>
            show ? tambahAlat.showModal() : tambahAlat.close();
    }


    // ================= MODAL EDIT ALAT =================
const editAlat = document.getElementById("editAlat");
if (editAlat) {
    const wrapper = editAlat.querySelector(".wrapper");

    editAlat.addEventListener("click", e => {
        if (!wrapper.contains(e.target)) editAlat.close();
    });

    window.openEditAlat = (id, nama, id_kategori, stok, kondisi) => {
        document.getElementById("edit_id_alat").value = id;
        document.getElementById("edit_nama_alat").value = nama;
        document.getElementById("edit_id_kategori").value = id_kategori;
        document.getElementById("edit_stok_alat").value = stok;
        document.getElementById("edit_kondisi_alat").value = kondisi;
        editAlat.showModal();
    };
}




    // ================= MODAL HAPUS ALAT =================
    const hapusAlat = document.getElementById("hapusAlat");
    if (hapusAlat) {
        const wrapper = hapusAlat.querySelector(".wrapper");

        hapusAlat.addEventListener("click", e => {
            if (!wrapper.contains(e.target)) hapusAlat.close();
        });

        window.openHapusAlat = (id, nama) => {
            document.getElementById("hapus_id").value = id;
            document.getElementById("hapus_nama_alat").textContent = nama;
            hapusAlat.showModal();
        };
    }







    // ================= MODAL TAMBAH USER =================
    const tambahUser = document.getElementById("tambahUser");
    if (tambahUser) {
        const wrapper = tambahUser.querySelector(".wrapper");

        tambahUser.addEventListener("click", e => {
            if (!wrapper.contains(e.target)) tambahUser.close();
        });

        window.showTambahDialog = (show) =>
            show ? tambahUser.showModal() : tambahUser.close();
    }

    


    // ================= MODAL EDIT USER =================
    const editUser = document.getElementById("editUser");
    if (editUser) {
        const wrapper = editUser.querySelector(".wrapper");

        editUser.addEventListener("click", e => {
            if (!wrapper.contains(e.target)) editUser.close();
        });

        window.openEditUser = (id, username, role) => {
            document.getElementById("edit_id").value = id;
            document.getElementById("edit_username").value = username;
            document.getElementById("edit_role").value = role;
            editUser.showModal();
        };
    }

    
    // ================= MODAL HAPUS USER =================
    const hapusUser = document.getElementById("hapusUser");
    if (hapusUser) {
        const wrapper = hapusUser.querySelector(".wrapper");

        hapusUser.addEventListener("click", e => {
            if (!wrapper.contains(e.target)) hapusUser.close();
        });

        window.openHapusUser = (id, username) => {
            document.getElementById("hapus_id").value = id;
            document.getElementById("hapus_username").textContent = username;
            hapusUser.showModal();
        };
    }

    

}   );

//TIMEOUT ALERT MESSAGE
    const alertBox = document.querySelector(".alert");

    if (alertBox) {
        setTimeout(() => {
            alertBox.classList.remove("show");
            alertBox.classList.add("fade");

            setTimeout(() => {
                alertBox.remove();
            }, 500);
        }, 10000); // 5 detik
    }
