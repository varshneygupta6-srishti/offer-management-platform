import { useEffect,useState } from "react";
import api from "../../api";

export default function Applications(){
    const [data,setData]=useState([]);
    const token = localStorage.getItem("token");

    useEffect(()=>{
        api.get("/my-applications",{headers:{Authorization:`Bearer ${token}`}})
        .then(res=>setData(res.data.data));
    },[]);

    return (
        <div>
            <h2>My Applications</h2>

            {data.map(a=>(
                <div key={a.id}>
                    {a.status}
                </div>
            ))}
        </div>
    );
}