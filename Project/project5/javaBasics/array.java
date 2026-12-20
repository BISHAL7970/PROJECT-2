import java.util.*;
public class array {
    public static void update(int marks[]){
        for(int i=0;i<marks.length;i++){
            marks[i]=marks[i]+1;
        }
    }
    public static void main(String[] args) {
        int marks[]={97,98,99};
        update(marks);
        for(int i=0;i<marks.length;i++){
        System.out.print(" "+marks[i]);}
        // int marks[]=new int[50];
        // Scanner sc=new Scanner(System.in);
        // marks[0]=sc.nextInt();
        // marks[1]=sc.nextInt();
        // marks[2]=sc.nextInt();

        // System.out.println("phy:"+marks[0]);
        // System.out.println("chem:"+marks[1]);
        // System.out.println("math:"+marks[2]);
        // marks[2]=100;
        // int percentage=(marks[0]+marks[1]+marks[2])/3;
        // System.out.println("math:"+marks[2]);
        // System.out.println("percentage:"+percentage+"%");
        // System.out.println("length of array:"+marks.length);

    }
}
