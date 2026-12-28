   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

   <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

   <script>
       Livewire.on('success', data => {
           console.log(data);
           toastr.success(data[0].message);
       });

       Livewire.on('error', data => {
           toastr.error(data[0].message);
       });

       Livewire.on('info', data => {
       });

       Livewire.on('warning', data => {
           toastr.warning(data.message);
       });

       Livewire.on('livewire-error', data => {
           toastr.error(data[0].message);
       });
   </script>
