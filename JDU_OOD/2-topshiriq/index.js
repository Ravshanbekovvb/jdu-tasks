class Bank{
    constructor(name,id){
        this.name = name
        this.id = id 
    }

    get getNameAndId(){
        console.log('ism:' + this.name);
        console.log('id:' + this.id);
        
    }
    get getName(){
        console.log('ism:'+ this.name);
    }        
}

