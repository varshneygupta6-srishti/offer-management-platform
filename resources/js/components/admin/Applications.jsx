import { useEffect,useState } from "react";
import api from "../../api";

export default function Applications(){
    const [data,setData]=useState([]);
    const token = localStorage.getItem("token");

    useEffect(()=>{
        api.get("/admin/applications",{headers:{Authorization:`Bearer ${token}`}})
        .then(res=>setData(res.data.data));
    },[]);

    const update = async(id,status)=>{
        await api.put(`/admin/applications/${id}`,{status},{
            headers:{Authorization:`Bearer ${token}`}
        });
        alert("Updated");
    }

    return (
        <div>
            <h2>Applications</h2>

            {data.map(a=>(
                <div key={a.id}>
                    {a.status}

                    <button onClick={()=>update(a.id,"approved")}>Approve</button>
                    <button onClick={()=>update(a.id,"rejected")}>Reject</button>
                </div>
            ))}
        </div>
    );
}