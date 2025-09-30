import java.util.*;
class GenericStack<T>{
private List<T> stack=new ArrayList<>();
void push(T item){
stack.add(item);
}
T pop(){return stack.remove(stack.size()-1_);}
}
public class Q1{
public staic void main(String[] s){
GenericStack<Integer> s=new GenericStack<>();
s.push(10);
s.push(20);
System.out.println(s.pop());
System.out.println(s.pop());
}
}