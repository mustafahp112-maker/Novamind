import './bootstrap';
import { marked } from "marked";

console.log("App.js Loaded");


window.sendMessage = async function () {

    const input = document.getElementById("message");
    const chat = document.getElementById("chatBox");

    let text = input.value.trim();

    if (text === "") return;


    chat.innerHTML += `
        <div style="text-align:right;margin:20px 0;">
            <div style="
                display:inline-block;
                background:#2563eb;
                padding:15px;
                border-radius:12px;
                color:white;
                max-width:70%;
            ">
                ${text}
            </div>
        </div>
    `;


    input.value = "";


    chat.innerHTML += `
        <div id="loading" class="bot">
            Thinking...
        </div>
    `;


    try {

        const res = await fetch("/chat", {

            method:"POST",

            headers:{
                "Content-Type":"application/json",
                "X-CSRF-TOKEN":
                document.querySelector('meta[name="csrf-token"]').content
            },

            body:JSON.stringify({

                message:text,

                chat_id:localStorage.getItem("chat_id")

            })

        });


        const data = await res.json();


        document.getElementById("loading")?.remove();


        if(data.chat_id){

            localStorage.setItem("chat_id",data.chat_id);

        }


        chat.innerHTML += `
            <div class="bot" style="margin:20px 0;">
                ${marked.parse(data.reply || data.error || "No response")}
            </div>
        `;


        loadHistory();


    } catch(error){

        document.getElementById("loading")?.remove();

        chat.innerHTML += `
            <div class="bot">
                Error: ${error.message}
            </div>
        `;

    }


    chat.scrollTop = chat.scrollHeight;

};





// NEW CHAT

window.newChat = async function () {


    const res = await fetch("/new-chat", {

        method:"POST",

        headers:{
            "X-CSRF-TOKEN":
            document.querySelector('meta[name="csrf-token"]').content
        }

    });


    const data = await res.json();


    localStorage.setItem("chat_id",data.id);



    document.getElementById("chatBox").innerHTML = `

        <div class="bot">

            👋 New chat started

            <br><br>

            Ask me anything...

        </div>

    `;


    loadHistory();

};






// LOAD HISTORY

async function loadHistory(){
window.loadHistory = loadHistory;

    const res = await fetch("/history");

    const chats = await res.json();


    const history = document.getElementById("history");


    if(!history) return;


    history.innerHTML="";


    chats.forEach(chat=>{


        history.innerHTML += `

        <div class="chat-card">


            <div class="chat-title"
            onclick="openChat(${chat.id})">

                ${chat.title ?? "New Chat"}

            </div>


            <div class="menu">


    <button class="menu-btn"
    onclick="toggleMenu(event,${chat.id})">

        ⋮

    </button>


    <button 
    class="delete-btn"
    id="delete-${chat.id}"
    onclick="deleteChat(${chat.id})">

        Delete

    </button>


</div>
        </div>

        `;


    });


}






// OPEN CHAT

window.openChat = async function(id){


    localStorage.setItem("chat_id",id);


    const res = await fetch(`/chat/${id}`);


    const chat = await res.json();


    const box=document.getElementById("chatBox");


    box.innerHTML="";


    chat.messages.forEach(message=>{


        if(message.role==="user"){


            box.innerHTML += `

            <div style="text-align:right;margin:20px 0;">

                <div style="
                display:inline-block;
                background:#2563eb;
                padding:15px;
                border-radius:12px;
                color:white;
                ">

                    ${marked.parse(message.message)}

                </div>

            </div>

            `;


        }else{


            box.innerHTML += `

            <div class="bot">

${marked.parse(message.message)}
            </div>

            `;

        }


    });


};







// DELETE CHAT

window.deleteChat = async function(id){


    if(!confirm("Delete this chat?")) return;



    await fetch(`/chat/${id}`,{

        method:"DELETE",

        headers:{

            "X-CSRF-TOKEN":
            document.querySelector('meta[name="csrf-token"]').content

        }

    });


   loadHistory();
localStorage.removeItem("chat_id");


    document.getElementById("chatBox").innerHTML = `

        <div class="bot">

            🗑️ Chat deleted

        </div>

    `;


};







// MENU
window.toggleMenu = function(event,id){

    event.stopPropagation();

    const deleteBtn = document.getElementById("delete-"+id);
    const dots = event.currentTarget;

    document.querySelectorAll(".delete-btn").forEach(btn=>{
        btn.style.display="none";
    });

    document.querySelectorAll(".menu-btn").forEach(btn=>{
        btn.style.display="block";
    });

    dots.style.display="none";
    deleteBtn.style.display="block";

};






document.addEventListener("click",function(){

    document.querySelectorAll(".delete-btn").forEach(btn=>{
        btn.style.display="none";
    });

    document.querySelectorAll(".menu-btn").forEach(btn=>{
        btn.style.display="block";
    });

});







loadHistory();






// ENTER TO SEND

document.addEventListener("DOMContentLoaded",()=>{


    const input=document.getElementById("message");


    if(input){

        input.addEventListener("keydown",function(e){

            if(e.key==="Enter" && !e.shiftKey){

                e.preventDefault();

                sendMessage();

            }

        });

    }


});