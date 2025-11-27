<script>
    $(function() {
        $(document).on('click', '.sendCreateContact', function() {
            localStorage.setItem('contactDataSended', true)
            localStorage.removeItem('objectDataSended')
        })

        $(document).on('click', '.sendObjectData', function() {
            localStorage.setItem('objectDataSended', true)
            localStorage.removeItem('contactDataSended')
        })

        $('.selectContactForm').on('change', function(e){
            e.preventDefault()
            if($(this).val() === 'create') {
                MicroModal.show('modal-1-contact', modalOptions);
                $('#modal-1-contact input[name = source-select]').val('primary');
                $(this).val('')
            }
        })

        $('#modal-form').submit((e) => {
            e.preventDefault();

            const modal = $('#modal-create-site'),
                form = document.getElementById('modal-form'),
                formData = new FormData(form);

            modal.find('#modal-submit').attr('disabled',true);
            modal.find('main').addClass('disabled-block')
            modal.find('footer').addClass('disabled-block')

            $.ajax({
                type: 'POST',
                processData: false,
                contentType: false,
                dataType: "json",
                url: '{{ route(locale(). '.customer-create-object') }}',
                data: formData,
                success: function (data) {
                    $('.objectCreateSelect').append('<option value="' + data.id + '" ' +
                        'data-address="' + data.address + '" ' +
                        'data-city="' + data.city + '" ' +
                        'data-zip="' + data.zip + '">' + data.name + '</option>');

                    $('.objectCreateSelect').val(data.id).trigger('change');
                    $('.primary-contact-selector').val(data.contact_id).trigger('change');
                    $('#secondary_contact').val(modal.find('#objectCreateSecondaryContactsTable tbody tr:first-child').data('id')).trigger('change')

                    modal.find('#objectCreateSecondaryContactsTable tbody').empty();
                    modal.find('form').trigger('reset');

                    MicroModal.close('modal-create-site');

                    modal.find('#modal-submit').attr('disabled',false);
                    modal.find('main').removeClass('disabled-block')
                    modal.find('footer').removeClass('disabled-block')

                },
                error: function () {
                    modal.find('#modal-submit').attr('disabled',false);
                    modal.find('main').removeClass('disabled-block')
                    modal.find('footer').removeClass('disabled-block')
                }
            })
        })
    });
    //---------------------------------------------------------------------------
    $(function () {
        $('.objectCreateSelect').on('change', function(e) {
            e.preventDefault()
            if ($(this).val() == 'create') {
                $(".objectModalOpen").trigger('click')
                $(this).val('')
            }
        });

        $('#secondary_contact').on('change', function (e) {
            e.preventDefault()
            if ($(this).val() == 'create') {
                MicroModal.show('modal-1-contact', modalOptions);
                $('#modal-1-contact input[name = source-select]').val('secondary');
                $(this).val('')
            }
        });

        $('.modal-secondary-contact-selector').on('change', function (e) {
            e.preventDefault();
        });
    })
</script>
