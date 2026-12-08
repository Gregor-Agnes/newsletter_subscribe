var e=document.getElementById(`iAmNotASpamBotContainer`),t=e!==null&&e.dataset.iamnotaspambotvalue?e.dataset.iamnotaspambotvalue:void 0,n=e!==null&&e.dataset.iamnotarobotlabel?e.dataset.iamnotarobotlabel:void 0,r=e!==null&&e.dataset.mandatoryfield?e.dataset.mandatoryfield:void 0,i=()=>{let e=document.createElement(`label`);if(e.classList.add(`block`),e.innerHTML=`
<input id="iAmNotASpamBotHere" class="hidden" type="checkbox" name="iAmNotASpamBotHere" value="${t}">
<label class="label checkbox hidden" style="display: none;" for="iAmNotASpamBotHere">
    ${n}
</label>

<input type="hidden" name="iAmNotASpamBot" value="">
<label class="inline-flex items-center" for="iAmNotASpamBot">
<input id="iAmNotASpamBot" type="checkbox" name="iAmNotASpamBot" value="${t}"  class="border-solid border-gray-600 form-checkbox">
     <span class="ml-2">${n}</span>
</label>`,document.getElementById(`NewsletterSubscribeSubmit`).closest(`div`).before(e),document.getElementById(`NewsletterSubscribeSubmit`).closest(`form`).classList.contains(`spambotFailed`)){let t=document.createElement(`p`);t.classList.add(`-mt-4`),t.classList.add(`text-sm`),t.innerHTML=r,e.after(t)}};t!==void 0&&document.addEventListener(`DOMContentLoaded`,()=>{i()});