var e=document.getElementById(`iAmNotASpamBotContainer`),t=e!==null&&e.dataset.iamnotaspambotvalue?e.dataset.iamnotaspambotvalue:void 0,n=e!==null&&e.dataset.iamnotarobotlabel?e.dataset.iamnotarobotlabel:void 0,r=e!==null&&e.dataset.mandatoryfield?e.dataset.mandatoryfield:void 0,i=()=>{let e=document.getElementById(`NewsletterSubscribeSubmit`);if(e===null){console.error(`newsletter_subscribe: #NewsletterSubscribeSubmit not found. Custom Subscribe/ShowForm.html templates must keep the submit button with this id, see README.md#using-custom-templates.`);return}let i=document.createElement(`label`);if(i.classList.add(`block`),i.innerHTML=`
<input id="iAmNotASpamBotHere" class="hidden" type="checkbox" name="iAmNotASpamBotHere" value="${t}">
<label class="label checkbox hidden" style="display: none;" for="iAmNotASpamBotHere">
    ${n}
</label>

<input type="hidden" name="iAmNotASpamBot" value="">
<label class="inline-flex items-center" for="iAmNotASpamBot">
<input id="iAmNotASpamBot" type="checkbox" name="iAmNotASpamBot" value="${t}"  class="border-solid border-gray-600 form-checkbox">
     <span class="ml-2">${n}</span>
</label>`,e.closest(`div`).before(i),e.closest(`form`).classList.contains(`spambotFailed`)){let e=document.createElement(`p`);e.classList.add(`-mt-4`),e.classList.add(`text-sm`),e.innerHTML=r,i.after(e)}};t!==void 0&&document.addEventListener(`DOMContentLoaded`,()=>{i()});