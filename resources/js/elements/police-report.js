import {сhooseAllChecboxes} from '../helpers'

if (document.getElementById('сhoose-all')) {
  сhooseAllChecboxes()
}

let curStep = 0;
(function() {
  try {
    const wrapper = document.querySelector('div.wrapper[data-step]')
    curStep = Number(wrapper.dataset.step)
    const steps = wrapper.getElementsByClassName('step')
    fillSteps(steps, curStep)
    btnBack()
    initModal()
  } catch (error) {
  }
}());

(function() {
  if (curStep === 5) {
    showAnotherVariant()
    // showMoreAboutCrimeScene()
    showAdditionalTextArea(9)
    showAdditionalTextArea(11)
    showAdditionalTextArea(13)
  }
}());

function initModal() {
  const btnClose = document.getElementById('cancel_report')
  btnClose.addEventListener('click', () => {
    openModal()
  })
  document.getElementById('btn_no').addEventListener('click', closeModal)
  document.getElementById('close-icon').addEventListener('click', closeModal)
  document.getElementById('cancel-report-modal').addEventListener('click', closeModal)
}

function openModal() {
  const modalClose = document.getElementById('cancel-report-modal')
  modalClose.classList.add('open-modal')
}

function closeModal(e) {
  e.stopPropagation()
  if (e.target.className !== 'police-modal-overlay' && e.target.id !== 'btn_no' && e.target.id !== 'close-icon') {
    return
  }

  const ANIMATION_SPEED = 200
  const modalClose = document.getElementById('cancel-report-modal')
  modalClose.classList.remove('open-modal')
  modalClose.classList.add('hide-modal')
  setTimeout(() => {
    modalClose.classList.remove('hide-modal')
  }, ANIMATION_SPEED)
}

function showAnotherVariant() {
  const subject = document.getElementsByName('subject')[0]
  subject.addEventListener('change',() => {
    if (subject.options[subject.selectedIndex].id == 'another_variant_option') {
      showInput()
    } else {
      hideInput()
    }
  })
}

function showMoreAboutCrimeScene () {
  const checkeboxes = [ document.getElementById('c5'), document.getElementById('c6') ]
  const crimeScene = document.getElementById('crime-scene')

  checkeboxes.forEach(item => {
    item.addEventListener('change',() => {
      if (c5.checked) {
        crimeScene.classList.add('show-v2')
      } else {
        crimeScene.classList.remove('show-v2')
      }
    })
  })
}

function showAdditionalTextArea(numberOfcheckebox) {
  const checkeboxes = [ document.getElementById(`c${numberOfcheckebox}`), document.getElementById(`c${numberOfcheckebox+1}`) ]
  const textArea = document.getElementById(`c${numberOfcheckebox}-text-area`)

  checkeboxes.forEach(item => {
    item.addEventListener('change',() => {
      if (checkeboxes[0].checked) {
        textArea.classList.add('show-checkbox-text-area')
      } else {
        textArea.classList.remove('show-checkbox-text-area')
      }
    })
  })
}

(function() {

  const upload = document.getElementById('file-upload')
  if (upload && curStep != 0) {
    upload.addEventListener('input', () => {
      // нужно проверить на каком шаге это должно быть
      console.log(curStep, 'curStep');
      if (curStep != 4) {
        const uploadLabel = document.querySelector('label.custom-file-upload')
        uploadLabel.innerHTML = upload.value.substring(upload.value.lastIndexOf('\\') + 1)
        console.log(uploadLabel);
      } else {
        fillChoosenPhotoList()
      }
    })

    // проверка поддержки браузера
    const isAdvancedUpload = function() {
      var div = document.createElement('div');
      return (('draggable' in div) || ('ondragstart' in div && 'ondrop' in div)) && 'FormData' in window && 'FileReader' in window;
    }();

    if (isAdvancedUpload) {
      document.getElementById('drug-n-drop').classList.remove('d-none')
      let droppedFiles = false;

      const $form = $('#drug-n-drop')
      $form.on('drag dragstart dragend dragover dragenter dragleave drop', function(e) {
        e.preventDefault();
        e.stopPropagation();
      })
      .on('dragover dragenter', function() {
        $form.addClass('is-dragover');
      })
      .on('dragleave dragend drop', function() {
        $form.removeClass('is-dragover');
      })
      .on('drop', function(e) {
        droppedFiles = e.originalEvent.dataTransfer.files;
        console.log(droppedFiles);
        for (let id in droppedFiles) {

        }
        const upload = document.getElementById('file-upload')
        upload.files = droppedFiles
        fillChoosenPhotoList()
      });

    } else {
      document.getElementById('flie-upload-block').classList.remove('d-none')
      document.getElementById('flie-upload-block').classList.add('d-flex')
    }
  }

  jQuery('body').on('click', '.remove-stored-file', function (e) {
    jQuery(this).closest('.stored-file-item').remove();
    if (jQuery('.list-of-choosen-photos .stored-file-item').length == 0) {
      jQuery('.list-of-choosen-photos').addClass('d-none')
    }
  })
  jQuery('.prev-step-perform.prev-step-files').click(function () {
    let redirectPath = jQuery(this).data('redirectLocale');
    uploadloadAndRedirectBack(redirectPath);
  })

  function uploadloadAndRedirectBack(prevStep) {
    let prevStepChunks = prevStep.split('/');
    if (prevStepChunks[prevStepChunks.length-1] === 'chosen-list-product') {
      let form = document.getElementById('form-upload');
      form.action = 'upload-report-back';
      form.submit();
    } else {
      window.location.href = prevStep;
    }
  }
}());

const showInput = () => {
  const input = document.getElementById('another_variant_input')
  input.classList.add('show')
  input.classList.add('mt-4')
}

const hideInput = () => {
  const input = document.getElementById('another_variant_input')
  input.classList.remove('show')
  input.classList.remove('mt-4')

}

function hideButtonCancel() {
  const btnCancel = document.getElementById('cancel_report')
  btnCancel.style.display='none'
}

function fillSteps(steps, curStep) {
  for(let i = 1; i <= curStep; ++i) {
    steps[i].className += ' step-active'
  }
  if (curStep === 0) {
    hideButtonCancel()
  }
}

function loadAndRedirect(prevStep) {
  let prevStepChunks = prevStep.split('/');
  if (prevStepChunks[prevStepChunks.length-1] === 'chosen-list-product') {
    let form = document.getElementById('form-upload');
    form.action = 'upload-report-back';
    form.submit();
  } else {
    window.location.href = prevStep;
  }
}

function btnBack() {
  const btnBackContainer = $('#btn_back'),
    prevSteps = btnBackContainer.data('steps').split(' ');

  if (curStep == 0) {
    return
  }

  btnBackContainer.html(`
    <button class="btn-like-text link text-capitalize" style="outline: none;">
        <img src="/assets/images/heroicons/outline/chevron-left.svg" class="heroicon step" alt=""> &nbsp; <span class="adapvive">${btnBackContainer.data('back')}</span>
    </button>`);

  btnBackContainer.click(function() {
    loadAndRedirect(prevSteps[curStep-1])
  });
}

const removeFile = (upload, index) => {
  const arrFiles = upload.files
  upload.type = ''
  upload.type = 'file'

  const newFileList = new DataTransfer()
  for (let i = 0; i < arrFiles.length; i++) {
    if (i !== index) {
      newFileList.items.add(arrFiles[i])
    }
  }
  upload.files = newFileList.files
}

const fillChoosenPhotoList = (onDelete = false) => {
  const list = document.getElementById('list-of-choosen-photos')
  const cause = document.getElementById('cause')
  const upload = document.getElementById('file-upload')

  if (upload.files.length == 0 && (list.innerHTML == '' || onDelete)) {
    list.classList.add('d-none')
    // cause.classList.remove('d-none')
    return
  }
  if (upload.files.length != 0) {
    list.classList.remove('d-none')
    list.innerHTML = ''
    cause.classList.add('d-none')

    for (let i = 0; i < upload.files.length; ++i) {
      let div = document.createElement('div')

      const cross = document.createElement('div')
      cross.className = 'align-items-center'
      cross.innerHTML = '<img src="/assets/images/heroicons/outline/x-mark.svg" class="heroicon link" alt="">'
      cross.addEventListener('click', () => {
        removeFile(upload, i)
        fillChoosenPhotoList(true)
      })

      div.className = 'd-flex justify-content-between'
      div.innerHTML = `<div>${i + 1} ${upload.files[i].name}</div>`
      div.append(cross)

      list.append(div)
    }
  }
}


// drug and drop

