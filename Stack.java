public class Stack<T> {
    private int size;
    private T[] elements;
    private int top;

    @SuppressWarnings("unchecked")
    public Stack(int size) {
        this.size = size;
        elements = (T[]) new Object[size];  
        top = -1;
    }

    public void push(T item) {
        if (top < size - 1) {
            elements[++top] = item;
            System.out.println("Pushed: " + item);
        } else {
            System.out.println("Stack is full!");
        }
    }

    public T pop() {
        if (top >= 0) {
            T item = elements[top--];
            System.out.println("Popped: " + item);
            return item;
        } else {
            System.out.println("Stack is empty!");
            return null;
        }
    }

    public static void main(String[] args) {
        Stack<String> stringStack = new Stack<>(3);
        stringStack.push("Apple");
        stringStack.push("Banana");
        stringStack.push("Cherry");
        stringStack.push("Date");

        stringStack.pop();
        stringStack.pop();
        stringStack.pop();
        stringStack.pop();

        Stack<Integer> intStack = new Stack<>(2);
        intStack.push(100);
        intStack.push(200);
        intStack.pop();
    }
}

