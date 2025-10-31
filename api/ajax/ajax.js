export class ServerRequest extends XMLHttpRequest{

    constructor(method, url, valuesObject, mode = true){
        super();
        this.method = method; //Http method - GET | POST
        this.url = url; //Request destination
        this.properties =  valuesObject; //user's parameters (values)
        this.mode = mode; //AJAX | SJAX
    }

    sendRequest(){
        //After response comes from server, return a promise object. The promise object ensure the good or bad respose. never not null. (hanle the asynchronous operation)
        return new Promise((resolve, reject) => {

            this.onreadystatechange = () => {
                if(this.readyState == 4){ //Reject the promise after 1 state change, So I seperate the redystate and status checkings to 2 lines.

                    if(this.status == 200){
                        resolve(this.responseText);
                    }
                    else{
                        reject(`Error : ${this.status}`);
                    }
                }
            }

            this.keys = Object.keys(this.properties); // extract keys from values object

            //For GET method
            if(this.method == "GET"){
    
                let bindedUrl = this.url;
    
                //bind parameters to base url
                for(let i=0; i<this.keys.length; i++){
                    if(i == 0){
                        //encodeURIComponent = encode data for safe transmission. ex: insted of <space> add %
                        bindedUrl += `?${this.keys[i]}=${encodeURIComponent(this.properties[this.keys[i]])}`;
                    }
                    else{
                        bindedUrl += `&${this.keys[i]}=${encodeURIComponent(this.properties[this.keys[i]])}`;
                    }
                }
                this.open(this.method, bindedUrl, this.mode);
                this.send();
            }
    
            //For POST method
            else if(this.method == "POST"){
                this.form = new FormData();
    
                for(let i=0; i<this.keys.length; i++){
                    this.form.append(this.keys[i], this.properties[this.keys[i]]); //don't need to do manual encoding, formData is done for us.
                }
    
                this.open(this.method, this.url, this.mode);
                this.send(this.form);
            } 

        });
        
    }
}
