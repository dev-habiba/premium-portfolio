import Swal from 'sweetalert2';

export const confirmDelete = async (
    title = 'Are you sure?',
    text = 'You will not be able to recover this data!'
) => {
    const result = await Swal.fire({
        title,
        text,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel',
        reverseButtons: true,
    });

    return result.isConfirmed;
};

export const alertSuccess = (text = 'Operation successful!') => {
    return Swal.fire({
        title: 'Success!',
        text,
        icon: 'success',
        timer: 1800,
        showConfirmButton: false,
    });
};

export const alertError = (text = 'Something went wrong!') => {
    return Swal.fire({
        title: 'Failed!',
        text,
        icon: 'error',
    });
};