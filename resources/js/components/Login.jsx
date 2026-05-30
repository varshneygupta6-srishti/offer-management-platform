import { useState } from "react";
import api from "../api";

export default function Login() {
    const [email,setEmail]=useState("");
    const [password,setPassword]=useState("");

    const login = async ()=>{
        const res = await api.post("/login",{email,password});

        localStorage.setItem("token",res.data.token);
        localStorage.setItem("role",res.data.role);

        if(res.data.role === "admin"){
            window.location.href="/admin";
        } else {
            window.location.href="/offers";
        }
    }

    return (
        <div>
            <h2>Login</h2>
            <input placeholder="Email" onChange={e=>setEmail(e.target.value)} />
            <input type="password" onChange={e=>setPassword(e.target.value)} />
            <button onClick={login}>Login</button>
        </div>
    );
}