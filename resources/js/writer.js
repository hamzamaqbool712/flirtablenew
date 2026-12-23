import {Editor, Node, mergeAttributes} from '@tiptap/core';
import StarterKit from '@tiptap/starter-kit';
const StoryImage=Node.create({name:'storyImage',group:'block',atom:true,draggable:true,addAttributes(){return {src:{default:null},alt:{default:''}};},parseHTML(){return [{tag:'img[data-story-image]'}];},renderHTML({HTMLAttributes}){return ['img',mergeAttributes(HTMLAttributes,{'data-story-image':'true'})];}});
const form=document.querySelector('#writer');
const field=name=>form.elements.namedItem(name);
const status=document.querySelector('#state');
const modal=document.querySelector('#linkModal');
let timer, pending, dirty=false, leaving=false;
const editor=new Editor({
    element:document.querySelector('#rich'),
    extensions:[StarterKit.configure({link:{openOnClick:false},heading:{levels:[2,3]}}),StoryImage],
    content:field('body').value,
    editorProps:{attributes:{'aria-label':'Story content',role:'textbox'}},
    onUpdate:()=>{sync();schedule()}
});
field('body').style.display='none';
function sync(){
    field('body').value=editor.getHTML();
    const words=editor.getText().trim().split(/\s+/).filter(Boolean).length;
    document.querySelector('#words').textContent=words+' words';
    const duration=document.querySelector('#duration');
    if(duration) duration.textContent='~ '+Math.max(1,Math.ceil(words/220))+' min';
}
sync();
form.querySelectorAll('[data-command]').forEach(button=>{
    button.onclick=()=>{
        const cmd=button.dataset.command;
        if(cmd==='image')return;
        if(cmd==='link'){
            modal.querySelector('input').value=editor.getAttributes('link').href||'';
            modal.showModal();
        }else editor.chain().focus()[cmd]().run();
    };
});
modal.onclose=()=>{
    if(modal.returnValue!=='apply')return;
    const href=modal.querySelector('input').value;
    const chain=editor.chain().focus().extendMarkRange('link');
    if(!href)chain.unsetLink().run();
    else if(/^https?:\/\//i.test(href))chain.setLink({href}).run();
    else status.textContent='Use an http or https link.';
};
window.addEventListener('story-inline-images-selected',event=>{event.detail.forEach(image=>editor.chain().focus().insertContent({type:'storyImage',attrs:{src:image.full_url||image.url,alt:image.alt||image.title}}).run());});
const selector=form.querySelector('.selector');
if(selector) {
    const select=()=>{
        selector.querySelector('summary').textContent=selector.querySelector(':checked').parentElement.textContent.trim();
        selector.open=false;
    };
    selector.onchange=select;
    select();
}
function schedule(){
    dirty=true;
    clearTimeout(timer);
    status.textContent='Unsaved changes';
    if(form.dataset.autosave==='yes'&&!pending&&!leaving) timer=setTimeout(autosave,1700);
}
form.addEventListener('input',schedule);
async function autosave(){
    if(leaving||pending)return;
    dirty=false;
    const data=new FormData(form);
    data.set('action','auto');
    status.textContent='Saving…';
    pending=fetch(form.getAttribute('action'),{method:'POST',body:data,headers:{Accept:'application/json'}})
        .then(async response=>{
            const result=await response.json();
            if(!response.ok)throw Error(response.status===409?'Draft changed in another tab. Reload before saving.':result.message);
            field('id').value=result.id;
            field('revision').value=result.revision;
            const url=new URL(location.href);
            url.searchParams.set('id',result.id);
            history.replaceState(null,'',url);
            form.querySelectorAll('a[href*="simple="]').forEach(link=>{
                const dest=new URL(link.href);
                dest.searchParams.set('id',result.id);
                link.href=dest;
            });
            status.textContent='✓ Autosaved just now';
        }).catch(error=>{status.textContent='Not saved. '+error.message})
        .finally(()=>{pending=null;if(dirty&&!leaving)schedule()});
}
form.addEventListener('submit',async event=>{
    event.preventDefault();
    if(leaving)return;
    leaving=true;
    clearTimeout(timer);
    const submitter=event.submitter;
    if(pending)await pending;
    sync();
    const action=document.createElement('input');
    action.type='hidden';
    action.name='action';
    action.value=submitter?.value||'save';
    form.append(action);
    HTMLFormElement.prototype.submit.call(form);
});

