public class linearsearch {
    // public
    //  static int linearSearch(int numbers[],int key){
    //           for(int i=0;i<numbers.length;i++){
    //             if(numbers[i]==key){
    //                 return i;
    //             }
                
    //           }
    //           return -1;
    // }
    
    public static int menu(String menu[],String key){
        for(int i=0;i<menu.length;i++){
            if(menu[i]==key){
                return i;
            }
        }
        return -1;
    }
    public static void main(String[] args) {
        String menu[]={"samosa","jalebi","rasgula","chhola"};
        String key="rasgula";
        int index=menu(menu,key);
        if(index==-1){
            System.out.println("key not found");

        }
        else{
            System.out.println("key found at:"+index);
        }
        // int numbers[]={10,20,30,40,50,2,9};
        // int key=60;
        // int index=linearSearch(numbers, key);
        // if(index==-1){
        //     System.out.println("key not found");
        // }
        // else{
        // System.out.println("key found at:"+index);
        // }


    }
}
