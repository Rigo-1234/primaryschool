import { Button } from "@mui/material";
import { useRouter } from "next/navigation";
import { useSession } from "next-auth/react";

export default function Home() {
  const { data: session } = useSession();
  const router = useRouter();

  return (
    <div className="flex flex-col items-center justify-center min-h-screen py-2">
      <h1 className="text-4xl font-bold mb-8">Welcome to Primary School Management System</h1>
      
      {session ? (
        <div className="space-y-4">
          <p className="text-xl">Welcome, {session.user?.name}</p>
          <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
            <Button
              variant="contained"
              color="primary"
              onClick={() => router.push("/students")}
              className="w-full"
            >
              Student Management
            </Button>
            <Button
              variant="contained"
              color="primary"
              onClick={() => router.push("/attendance")}
              className="w-full"
            >
              Attendance
            </Button>
            <Button
              variant="contained"
              color="primary"
              onClick={() => router.push("/grades")}
              className="w-full"
            >
              Grades
            </Button>
          </div>
        </div>
      ) : (
        <Button
          variant="contained"
          color="primary"
          onClick={() => router.push("/login")}
          className="px-8 py-4"
        >
          Login
        </Button>
      )}
    </div>
  );
}
