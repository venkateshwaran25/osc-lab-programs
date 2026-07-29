const express=require('express');
const mongoose=require('mongoose');
const app=express();
app.use(express.urlencoded({
    extended:true
}));
mongoose.connect("mongodb://127.0.0.1:27017/employeedb");
console.log("DB Connected");

const Employee=
    mongoose.model("Employee",{
        empid :String,
        name:String,
        department:String
});

app.get("/",(req,res)=>{
    res.sendFile(__dirname+"/index.html");
});
app.post('/add',async(req,res)=>
{
   // console.log(req.body);
    await Employee.create({
        empid:req.body.empid,
        name:req.body.name,
        department:req.body.department
    });
res.send("EMPLOYEE ADDED !");
});

app.get("/view",async(req,res)=>{
    const employees = await Employee.find();
    let result =`
    <table>
    <tr>
    <th>Employee ID</th>
    <th>Employee Name</th>
    <th>department</th>
    </tr>
    `;
    employees.forEach((emp)=>{
        result +=`
        <tr>
        <td>${emp.empid}</td>
        <td>${emp.name}</td>
        <td>${emp.department}</td>
        </tr>
        `;
    });
result += `

</table>
`;
res.send(result);
});
app.listen(3001,function()
    {
        console.log("server is running in 3001 port");
    }
);