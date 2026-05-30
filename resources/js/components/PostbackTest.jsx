import { useState } from "react";
import api from "../api";

export default function PostbackTest(){
    const [token,setToken]=useState("");
    const [status,setStatus]=useState("");

    const send = async ()=>{
        await api.post("/postback",{token,status});
        alert("Postback Sent");
    }

    return (
        <div>
            <h2>Postback Tester</h2>

            <input placeholder="Tracking Token" onChange={e=>setToken(e.target.value)} />
            <input placeholder="Status (approved/rejected)" onChange={e=>setStatus(e.target.value)} />

            <button onClick={send}>Send</button>
        </div>
    );
}