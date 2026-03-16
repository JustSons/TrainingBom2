<style>
    .contentContainer{
        height: 100vh;
        width: 100vw;
        background-color: lightgray;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center; 
        gap: 1rem;
    }
    .listMakanan, .listHarga{
        width: 50%;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center; 
        background-color: orange;
    }
</style>

<div class="contentContainer">
    <div class="listMakanan"> 
        <h1 class="judul">List Makanan</h1>
        <ul>
            <li>Nasi Goreng</li>
            <li>Mie Goreng</li>
            <li>Ayam Goreng</li>
            <li>Rendang</li>
        </ul>
    </div>
    <div class="listHarga">
        <h1 class="judul">List Harga</h1>
        <ul>
            <li>Nasi Goreng : Rp. 15.000</li>
            <li>Mie Goreng : Rp. 10.000</li>
            <li>Ayam Goreng : Rp. 20.000</li>
            <li>Rendang : Rp. 25.000</li>
        </ul>
    </div>
</div><?php /**PATH C:\laragon\www\lara12\resources\views/content.blade.php ENDPATH**/ ?>